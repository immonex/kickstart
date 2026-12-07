// Vue & Co.
import Vue from 'vue'
import axios from 'axios'
import debounce from 'debounce'

// noUiSlider
import noUiSlider from 'nouislider'

// flatpickr
import flatpickr from 'flatpickr'
import { German } from 'flatpickr/dist/l10n/de.js'
import 'flatpickr/dist/themes/light.css'

// immonex Kickstart Components
import RangeSlider from './components/RangeSlider.vue'
import NumberOfMatches from './components/NumberOfMatches.vue'
import PhotonAutocomplete from './components/PhotonAutocomplete.vue'
import GooglePlacesAutocomplete from './components/GooglePlacesAutocomplete.vue'
import SearchSubmitButton from './components/SearchSubmitButton.vue'
import Toggle from './components/Toggle.vue'

const $ = jQuery
const searchFormElementIDs = []
const formSearchStateInitialized = []
const currentSearchRequestParamsStrings = []

function resetSearchForm(event = null) {
	if (!event && searchFormElementIDs.length === 0) return;

	const searchForm = event ?
		$(event.target).closest('form')[0] :
		document.getElementById(searchFormElementIDs[0])

	const searchFormID = '#' + (searchForm.id || 'inx-property-search')

	searchForm.reset()

	$(searchFormID + ' .inx-range-slider__nouislider').each(function(index, element) {
		const min = element.noUiSlider.options.range.min
		const max = element.noUiSlider.options.range.max
		const currentValue = element.noUiSlider.get()

		if (Array.isArray(currentValue)) {
			element.noUiSlider.set([min, max])
		} else {
			element.noUiSlider.set(min)
		}
	})

	$(searchFormID + ' select').each(function(index, element) {
		element.value = $(element).data('default')
	})

	const evt = new Event('reset', { bubbles: false, cancelable: true })
	if ($(searchFormID + ' input[name=inx-search-distance-search-location]').length) {
		$(searchFormID + ' input[name=inx-search-distance-search-location]')[0].dispatchEvent(evt)
	}

	$(
		searchFormID + ' input[type="search"]' +
		', ' + searchFormID + ' input[type="text"]' +
		', ' + searchFormID + ' input[type="hidden"]'
	).each(function(index, element) {
		if (
			!$(element).data('no-reset') &&
			element.name.substring(0, 11) === 'inx-search-'
		) {
			element.value = ''
		}
	})

	$(searchFormID + ' input[type="checkbox"]').each(function(index, element) {
		element.checked = false
	})

	$(searchFormID + ' .inx-form-element--radio input[type="radio"]').first().checked = true

	updateSearchState(event)

	return false
} // resetSearchForm

function updateSearchState(event = null) {
	let skipComponentUpdate = false
	let radius = false
	let location = false
	let removeSortParam = false

	if (event && typeof event === 'object') {
		const formEl = $(event.target).closest('form')

		if (event.target.getAttribute('name') === 'inx-search-distance-search-location') {
			radius = formEl.find('select[name=inx-search-distance-search-radius]').val()
			if (!radius) skipComponentUpdate = true
		}

		if (event.target.getAttribute('name') === 'inx-search-distance-search-radius') {
			location = formEl.find('input[name=inx-search-distance-search-location]').val()
			if (!location) skipComponentUpdate = true
		}
	}

	let isDistanceSearch = radius && location

	const currentURL = new URL(window.location.href)
	const currentParams = currentURL.searchParams
	const resetClicked = event && typeof event === 'object' && (event.currentTarget.classList.contains('inx-form-reset'))
	const sortOrderChanged = event && event.currentTarget?.name === 'inx-sort'

	let URLupdated = false

	if (!isDistanceSearch && currentParams.has('inx-sort', 'distance')) {
		removeSortParam = true
	}

	const searchFormIDs = !resetClicked && !sortOrderChanged && event && typeof event === 'object' ?
		[$(event.target).closest('form').attr('id')] :
		searchFormElementIDs

	$.each(searchFormIDs, (iForm, searchFormID) => {
		const formIndex = searchFormElementIDs.indexOf(searchFormID)
		const searchForm = $('#' + searchFormID)
		const formData = searchForm.serializeArray()
		const multiValueFields = {}

		$.each(formData, (i, field) => {
			if (field.name === 'inx-ipn-disable-pgn') return

			const fieldNameStore = field.name.replace(/\[\]$/, '')
			const containsMultipleValues = field.name.match(/\[\]$/)

			if (
				(iForm === 0 && !field.value && currentParams.has(field.name))
				|| (removeSortParam && field.name === 'inx-sort')
			) {
				currentParams.delete(field.name)
				URLupdated = true
			}

			if (!containsMultipleValues) {
				inx_state.search.forms[formIndex][fieldNameStore] = field.value

				if (
					iForm === 0
					&& field.value
					&& (
						!currentParams.has(field.name)
						|| currentParams.get(field.name) !== field.value
					)
					&& (
						!removeSortParam
						|| field.name !== 'inx-sort'
					)
				) {
					currentParams.set(field.name, field.value)
					URLupdated = true
				}

				return
			}

			if (typeof inx_state.search.forms[formIndex][fieldNameStore] === 'undefined') {
				inx_state.search.forms[formIndex][fieldNameStore] = []
			} else if (typeof inx_state.search.forms[formIndex][fieldNameStore] === 'string') {
				inx_state.search.forms[formIndex][fieldNameStore] = [inx_state.search.forms[formIndex][fieldNameStore]]
			}
			inx_state.search.forms[formIndex][fieldNameStore].push(field.value)

			if (iForm === 0) {
				multiValueFields[field.name] = multiValueFields[field.name] || []
				multiValueFields[field.name].push(field.value)
			}
		})

		if (iForm === 0) {
			const currentMultiValueKeys = [...new Set(Array.from(currentParams.keys()))]
				.filter(x => x.match(/\[\]$/))

			if (currentMultiValueKeys.length > 0) {
				currentMultiValueKeys.forEach(key => {
					if (!multiValueFields[key]) {
						currentParams.delete(key)
						URLupdated = true
					}
				})
			}

			for (const multiValueFieldName in multiValueFields) {
				const arrA = currentParams.getAll(multiValueFieldName)
				const arrB = multiValueFields[multiValueFieldName]
				const diff = arrA
                	.filter(x => !arrB.includes(x))
                	.concat(arrB.filter(x => !arrA.includes(x)))

				if (diff.length > 0) {
					currentParams.delete(multiValueFieldName)
					multiValueFields[multiValueFieldName].forEach(value => currentParams.append(multiValueFieldName, value))
					URLupdated = true
				}
			}
		}

		inx_state.search = Object.assign({}, inx_state.search)

		if (URLupdated || resetClicked) {
			// Delete default pagination parameter(s) on search parameter updates.
			for (const key of ['page', 'paged']) {
				if (currentParams.has(key)) {
					currentParams.delete(key)
					URLupdated = true
				}
			}

			for (const key of currentParams.keys()) {
				if (key.indexOf('e-page-') === 0) {
					const elementorLoop = document.getElementsByClassName('elementor-element-' + key.substring(7))
					const isPropertyLoop = elementorLoop.length && elementorLoop[0].querySelectorAll('.inx-real-estate-list').length

					if (isPropertyLoop) {
						// Delete Elementor pagination parameter(s) on search parameter updates.
						currentParams.delete(key)
						URLupdated = true
					}
				}
			}

			if (currentURL.pathname.match(/\/page\/[0-9]+/)) {
				// Delete default pagination path segment on search parameter updates.
				currentURL.pathname = currentURL.pathname.replace(/\/page\/[0-9]+/, '')
				URLupdated = true
			}
		}

		if (removeSortParam) {
			document.getElementsByName('inx-sort').forEach(function (currentValue, currentIndex, listObj) {
				const el = listObj[currentIndex]
				if (el.type === 'hidden') {
					el.value = ''
				}
			} )
		}

		if (URLupdated || !resetClicked || document.querySelectorAll('.inx-property-search').length > 1) {
			history.pushState(null, '', currentURL.href)

			if (!skipComponentUpdate) {
				debounce(function() {
					invokeComponentUpdates(searchFormID, searchForm, formIndex)
				}, 1000)()
			}
		}
	})
} // updateSearchState

function invokeComponentUpdates(searchFormID, searchForm, formIndex) {
	// Generate a parameter string for a GET search request excluding empty form fields.
	const requestParamsString = $('#' + searchFormID).find('input, select')
		.filter(function(i, field) {
			return $(field).val() !== ''
		})
		.serialize()
		.replace(/%5B([0-9]+)?%5D=/g, '[]=') // Decode [] in multi-value parameter names and remove indexes.
		.replace(/\[[0-9]+\]=/, '[]=') // Remove numeric indexes of unencoded parameters, too.
		.replace(/&inx-ipn-disable-pgn=1(?=&|$)|inx-ipn-disable-pgn=1(&|$)/, '') // Remove pagination disable parameter (map based backlinks only).

	let url = inx_state.core.rest_base_url + 'immonex-kickstart/v1/properties/'
	url += (url.indexOf('?') === -1 ? '?' : '&') + 'inx-r-response=count&inx-r-lang=' + inx_state.core.locale.substring(0, 2)
	let backlinkURL = $(searchForm).attr('action') || window.location.href.split('?')[0]
	if (requestParamsString) {
		url += '&' + requestParamsString
		backlinkURL += (backlinkURL.indexOf('?') === -1 ? '?' : '&') + requestParamsString
	}
	url += '&inx-backlink-url=' + encodeURIComponent(backlinkURL)
	inx_state.search.backlink_url = backlinkURL

	const specialParams = {}
	searchForm.find('select, input').not("[type='hidden']").each((index, field) => {
		if (
			$(field).attr('name') &&
			$(field).attr('name').substring(0, 4) === 'inx-' &&
			$(field).attr('name').substring(0, 11) !== 'inx-search-' &&
			$(field).val()
		) {
			specialParams[$(field).attr('name')] = $(field).val()
		}
	})

	const currentURL = new URL(window.location.href)
	const currentSearchParams = requestParamsString ? requestParamsString.split('&') : false
	const initiallyFilledFormFields = []

	if (currentSearchParams) {
		const currentSearchMultiValueParams = {}

		for (const param of currentSearchParams) {
			const keyValue = param.split('=')

			if (keyValue.length === 2 && keyValue[0].substring(keyValue[0].length - 2) === '[]') {
				const keyName = keyValue[0].substring(0, keyValue[0].length - 2)

				if (!currentSearchMultiValueParams[keyName]) {
					currentSearchMultiValueParams[keyName] = keyValue[1]
				} else {
					currentSearchMultiValueParams[keyName] += ',' + keyValue[1]
				}
			}
		}

		const urlSearchMultiValueParams = {}
		for (const param of currentURL.searchParams.entries()) {
			if (param[0].match(/\[([0-9]+)?\]/)) {
				const keyName = param[0].replace(/\[([0-9]+)?\]/, '')

				if (!urlSearchMultiValueParams[keyName]) {
					urlSearchMultiValueParams[keyName] = param[1]
				} else {
					urlSearchMultiValueParams[keyName] += ',' + param[1]
				}
			}
		}

		/**
		 * Check for search form fields initially filled with a value and NOT supplied
		 * via GET parameter already. (If present, other frontend components might have
		 * to be updated after the initial rendering.)
		 */
		for (const param of currentSearchParams) {
			const keyValue = param.split('=')

			if (keyValue[0].substring(keyValue[0].length - 2) === '[]') {
				const keyName = keyValue[0].substring(0, keyValue[0].length - 2)

				if (
					!urlSearchMultiValueParams[keyName]
					|| urlSearchMultiValueParams[keyName] !== currentSearchMultiValueParams[keyName]
				) {
					initiallyFilledFormFields.push(keyName)
				}
			} else if (!currentURL.searchParams.get(keyValue[0])) {
				initiallyFilledFormFields.push(keyValue[0])
			}
		}

		if (initiallyFilledFormFields.length && !formSearchStateInitialized.includes(searchFormID)) {
			formSearchStateInitialized.push(searchFormID)
		}
	}

	let changeParams = {
		url: url,
		paramsString: requestParamsString,
		specialParams: specialParams,
		formIndex: formIndex,
		searchStateInitialized: formSearchStateInitialized.includes(searchFormID)
	}

	searchForm.closest('.inx-property-search').trigger('search:change', changeParams)

	if (!formSearchStateInitialized.includes(searchFormID)) formSearchStateInitialized.push(searchFormID)
} // invokeComponentUpdates

function updateNumberOfMatches(event, changeParams) {
	if (changeParams.paramsString !== currentSearchRequestParamsStrings[changeParams.formIndex]) {
		currentSearchRequestParamsStrings[changeParams.formIndex] = changeParams.paramsString

		if (changeParams.url.substring(0, 2) === '//') {
			changeParams.url = window.location.protocol + changeParams.url
		}

		const url = new URL(changeParams.url)
		const urlParams = new URLSearchParams(url.search)

		urlParams.delete('inx-backlink-url')
		const queryURL = url.origin + url.pathname + '?' + urlParams.toString()

		axios
			.get(queryURL)
			.then(response => {
				if (isNaN(response.data)) return

				inx_state.search.forms[changeParams.formIndex].numberOfMatches = response.data
				if (changeParams.formIndex === 0) {
					inx_state.search.number_of_matches = response.data
				}

				inx_state.search = Object.assign({}, inx_state.search)
			})
			.catch(err => err)
	}
} // updateNumberOfMatches

function updateFiltersSortRequestParams(event, requestParams) {
	function maybeSwitchSortOption(jqEl, currentSortParam) {
		if (jqEl.length === 0) return

		const el = jqEl[0]
		const filterSelect = $(event.target).next('.inx-property-filters').find("select[name='inx-sort'")
		const filterSelectEl = filterSelect.length ? filterSelect[0] : false

		if (isDistanceSearch && $(el).find("option[value='distance']").length === 0) {
			el.options.add(new Option(inx_state.search.distance_sort_term, 'distance'), 0)
			el.value = 'distance'
			if (filterSelectEl) filterSelect.trigger('change')
			return
		}

		if (!isDistanceSearch && $(el).find("option[value='distance']").length === 1) {
			el.options.remove(0)
		}

		if (isDistanceSearch && (currentSortParam || el.value === 'distance')) return

		if (el.value === 'distance') {
			for (const option of el.options) {
				if (option.value !== 'distance') {
					el.value = option.value
				if (filterSelectEl) filterSelect.trigger('change')
					return
				}
			}
		}
	}

	let elementID = false
	const updateIDs = $(event.target).data('dynamic-update') || false
	if (!updateIDs) return

	if (requestParams.url.substring(0, 2) === '//') {
		requestParams.url = window.location.protocol + requestParams.url
	}

	const url = new URL(requestParams.url)
	const urlParams = new URLSearchParams(url.search)
	const isDistanceSearch = urlParams.has('inx-search-distance-search-location') && urlParams.has('inx-search-distance-search-radius')

	if (['1', 'all'].indexOf(updateIDs.toString().trim().toLowerCase()) !== -1) {
		// Update all property filter/sort component instances.
		$('.inx-property-filters').each((index, filterSortElement) => {
			elementID = $(filterSortElement).attr('id')
			if (
				elementID &&
				typeof inx_state.renderedInstances !== 'undefined' &&
				typeof inx_state.renderedInstances[elementID] !== 'undefined'
			) {
				inx_state.renderedInstances[elementID].requestParamsString = requestParams.paramsString || ''
				if (typeof requestParams.specialParams['inx-sort'] !== 'undefined') {
					$('#' + elementID + " select[name='inx-sort']").val(requestParams.specialParams['inx-sort'])
				} else {
					maybeSwitchSortOption($(filterSortElement).find("select[name='inx-sort']"), urlParams.get('inx-sort'))
				}
			}
		})
	} else {
		for (const rawElementID of updateIDs.split(',')) {
			elementID = rawElementID.trim()

			if ($('#' + elementID).length && $('#' + elementID).hasClass('inx-property-filters')) {
				// Update all property filter/sort component instance with the given ID.
				inx_state.renderedInstances[elementID].requestParamsString = requestParams.paramsString || ''
				if (typeof requestParams.specialParams['inx-sort'] !== 'undefined') {
					$('#' + elementID + " select[name='inx-sort']").val(requestParams.specialParams['inx-sort'])
				} else {
					maybeSwitchSortOption($('#' + elementID).find("select[name='inx-sort']"), urlParams.get('inx-sort'))
				}
			}
		}
	}
} // updateFiltersSortRequestParams

function changeSortOrder(event) {
	const filterSortForm = $(event.target).closest('form')
	const filterElementID = $(event.target).closest('.inx-property-filters').attr('id')

	if (
		filterElementID &&
		typeof inx_state.renderedInstances[filterElementID] !== 'undefined' &&
		typeof inx_state.renderedInstances[filterElementID].requestParamsString !== 'undefined'
	) {
		/**
		 * Parameters have been set dynamically via a search form component:
		 * Delete all search related hidden fields first and add new ones with
		 * the current values before submitting the sort/filter form.
		 */
		filterSortForm.find("input[type='hidden']").each((index, field) => {
			if ($(field).attr('name').substring(0, 11) === 'inx-search-') {
				$(field).remove()
			}
		})

		const paramsString = inx_state.renderedInstances[filterElementID].requestParamsString

		for (const param of paramsString.split('&')) {
			const keyValue = param.split('=')

			if (keyValue.length === 2 && keyValue[0] !== 'inx-sort') {
				/**
				 * Add new hidden fields with updated search values (except the sort order
				 * also existent in the search form).
				 */
				const input = $('<input>')
					.attr('type', 'hidden')
					.attr('name', keyValue[0])
					.val(keyValue[1])
				filterSortForm.append(input)
			}
		}
	}

	/**
	 * If dynamic updates based on the current search parameters are enabled,
	 * update the (probably hidden) sort element of the search form element
	 * if the sort order has been changed via the filter/sort bar.
	 */

	if ($('.inx-property-search.inx-dynamic-update').length) {
		$('.inx-property-search.inx-dynamic-update').each((index, searchForm) => {
			$($(searchForm).data('dynamic-update').split(',')).each((indexSplit, updateIDs) => {
				$(searchForm).find("[name='inx-sort']").val($(event.target).val())
			})
		})

		// Dynamic updates via search form instead of page reload.
		updateSearchState(event)
	} else {
		filterSortForm.submit()
	}
} // changeSortOrder

function submitSearchFormData() {
	/**
	 * Disable empty input and select elements to prevent empty
	 * GET parameters in the resulting URL.
	 */
	$(this).find('input, select')
		.filter(function() {
			return !this.value || $.trim(this.value).length == 0;
		})
		.attr('disabled', true);

	if ($(this).serializeArray().length === 0) {
		/**
		 * Reload the page only if no search parameters have been specified
		 * to prevent a trailing ? in the resulting URL.
		 */
		window.location = this.action
		return false
	}

	return true
} // submitSearchFormData

function initDatePickerFields() {
	let flatpickrOptions = { 'disableMobile': true }
	if ('de' === inx_state.core.locale.substring(0, 2)) {
		$.extend(flatpickrOptions, {
			'locale': German,
			'altInput': true,
			'altFormat': 'd.m.Y'
		})
	}
	$('.inx-search-input--type--date').flatpickr(flatpickrOptions)
} // initDatePickerFields

function initSearchFormInstances() {
	inx_state.vue_instances.property_search_forms = []

	$('.inx-property-search').each((index, searchForm) => {
		const searchFormID = searchForm.id || 'inx-property-search'
		const searchFormEl = document.getElementById(searchFormID)
		if (searchFormEl && searchFormEl.__vue__) return

		if (typeof inx_state.search.forms === 'undefined') {
			inx_state.search.forms = []
		}
		inx_state.search.forms.push({
			id: searchFormID,
			numberOfMatches: ''
		})

		inx_state.vue_instances.property_search_forms.push(
			new Vue({
				el: "#" + searchFormID,
				components: {
					'inx-range-slider': RangeSlider,
					'inx-number-of-matches': NumberOfMatches,
					'inx-photon-autocomplete': PhotonAutocomplete,
					'inx-google-places-autocomplete': GooglePlacesAutocomplete,
					'inx-search-submit-button': SearchSubmitButton,
					'inx-toggle': Toggle
				}
			})
		)

		$(searchForm).children('form').each((indexFormEl, formEl) => {
			const formElID = formEl.id || 'inx-property-search-main-form'
			const searchFormElID = '#' + formElID
			searchFormElementIDs.push(formElID)
			inx_state.search.forms[index].formElID = formElID

			$(searchFormElID + ' input, ' + searchFormElID + ' select').on('change', updateSearchState)
			$(searchFormElID + ' .inx-form-reset').on('click', resetSearchForm)

			$(searchFormElID).submit(submitSearchFormData)
		})
	})

	if (inx_state.vue_instances.property_search_forms.length > 0) {
		inx_state.vue_instances.property_search = inx_state.vue_instances.property_search_forms[0]
	}
} // initSearchFormInstances

async function init() {
	const orgURL = decodeURI(window.location.href)

	/**
	 * Remove pagination disable parameter (map based backlinks only) and indexes
	 * from multi-value parameter names.
	 */
	let currentURL = orgURL
		.replaceAll(/\[[0-9]+\]=/g, '[]=')
		.replace(/&inx-ipn-disable-pgn=1(?=&|$)|inx-ipn-disable-pgn=1(&|$)/, '')

	if (currentURL !== orgURL) {
		history.pushState(null, '', currentURL)
	}

	let debounceDelay = 600
	if (typeof inx_state !== 'undefined') {
		debounceDelay = inx_state.search?.form_debounce_delay || debounceDelay
	}

	initSearchFormInstances()
	initDatePickerFields()
	$(".inx-property-filters select[name='inx-sort']").on('change', changeSortOrder)

	$('.inx-property-search.inx-dynamic-update').each(function() { $(this).on('search:change', debounce(updateFiltersSortRequestParams, 100)) })
	$('.inx-property-search').each(function() { $(this).on('search:change', debounce(updateNumberOfMatches, debounceDelay)) })

	$("form[id^='inx-property-search-main-form']").each((index, searchForm) => {
		if (
			$(searchForm).data('form-action-autodetect')
			&& (
				$('.inx-property-list').length
				|| $('.inx-real-estate-list').length
			)
		) {
			/**
			 * Set the current page (URL specified via form action autodetect attribute)
			 * as search form action if a list element is present here.
			 */
			searchForm.action = $(searchForm).data('form-action-autodetect')
		}
	})

	window.setTimeout(updateSearchState, debounceDelay)
} // init

export { init }