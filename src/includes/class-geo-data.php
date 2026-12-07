<?php
/**
 * Class Geo_Data
 *
 * @package immonex\Kickstart
 */

namespace immonex\Kickstart;

/**
 * Geo/Location related data.
 */
class Geo_Data {

	const COUNTRIES = [
		'de' => [
			'iso3'    => 'deu',
			'name_en' => 'Germany',
			'name_de' => 'Deutschland',
		],
		'at' => [
			'iso3'    => 'aut',
			'name_en' => 'Austria',
			'name_de' => 'Österreich',
		],
		'ch' => [
			'iso3'    => 'che',
			'name_en' => 'Switzerland',
			'name_de' => 'Schweiz',
		],
		'lu' => [
			'iso3'    => 'lux',
			'name_en' => 'Luxembourg',
			'name_de' => 'Luxemburg',
		],
		'be' => [
			'iso3'    => 'bel',
			'name_en' => 'Belgium',
			'name_de' => 'Belgien',
		],
		'fr' => [
			'iso3'    => 'fra',
			'name_en' => 'France',
			'name_de' => 'Frankreich',
		],
		'nl' => [
			'iso3'    => 'nld',
			'name_en' => 'Netherlands',
			'name_de' => 'Niederlande',
		],
		'dk' => [
			'iso3'    => 'dnk',
			'name_en' => 'Denmark',
			'name_de' => 'Dänemark',
		],
		'pl' => [
			'iso3'    => 'pol',
			'name_en' => 'Poland',
			'name_de' => 'Polen',
		],
		'es' => [
			'iso3'    => 'esp',
			'name_en' => 'Spain',
			'name_de' => 'Spanien',
		],
		'it' => [
			'iso3'    => 'ita',
			'name_en' => 'Italy',
			'name_de' => 'Italien',
		],
		'gr' => [
			'iso3'    => 'grc',
			'name_en' => 'Greece',
			'name_de' => 'Griechenland',
		],
		'ee' => [
			'iso3'    => 'est',
			'name_en' => 'Estonia',
			'name_de' => 'Estland',
		],
		'lv' => [
			'iso3'    => 'lva',
			'name_en' => 'Latvia',
			'name_de' => 'Lettland',
		],
		'lt' => [
			'iso3'    => 'ltu',
			'name_en' => 'Lithuania',
			'name_de' => 'Litauen',
		],
		'pt' => [
			'iso3'    => 'prt',
			'name_en' => 'Portugal',
			'name_de' => 'Portugal',
		],
		'sk' => [
			'iso3'    => 'svk',
			'name_en' => 'Slovakia',
			'name_de' => 'Slowakei',
		],
		'cz' => [
			'iso3'    => 'cze',
			'name_en' => 'Czech Republic',
			'name_de' => 'Tschechische Republik',
		],
		'hr' => [
			'iso3'    => 'hrv',
			'name_en' => 'Croatia',
			'name_de' => 'Kroatien',
		],
		'ro' => [
			'iso3'    => 'rou',
			'name_en' => 'Romania',
			'name_de' => 'Rumänien',
		],
		'si' => [
			'iso3'    => 'svn',
			'name_en' => 'Slovenia',
			'name_de' => 'Slowenien',
		],
		'hu' => [
			'iso3'    => 'hun',
			'name_en' => 'Hungary',
			'name_de' => 'Ungarn',
		],
		'fi' => [
			'iso3'    => 'fin',
			'name_en' => 'Finland',
			'name_de' => 'Finnland',
		],
		'ie' => [
			'iso3'    => 'irl',
			'name_en' => 'Ireland',
			'name_de' => 'Irland',
		],
		'mt' => [
			'iso3'    => 'mlt',
			'name_en' => 'Malta',
			'name_de' => 'Malta',
		],
		'se' => [
			'iso3'    => 'swe',
			'name_en' => 'Sweden',
			'name_de' => 'Schweden',
		],
		'cy' => [
			'iso3'    => 'cyp',
			'name_en' => 'Cyprus',
			'name_de' => 'Zypern',
		],
		'al' => [
			'iso3'    => 'alb',
			'name_en' => 'Albania',
			'name_de' => 'Albanien',
		],
		'li' => [
			'iso3'    => 'lie',
			'name_en' => 'Liechtenstein',
			'name_de' => 'Liechtenstein',
		],
		'ru' => [
			'iso3'    => 'rus',
			'name_en' => 'Russia',
			'name_de' => 'Russland',
		],
		'ad' => [
			'iso3'    => 'and',
			'name_en' => 'Andorra',
			'name_de' => 'Andorra',
		],
		'is' => [
			'iso3'    => 'isl',
			'name_en' => 'Iceland',
			'name_de' => 'Island',
		],
		'mk' => [
			'iso3'    => 'mkd',
			'name_en' => 'North Macedonia',
			'name_de' => 'Nordmazedonien',
		],
		'sm' => [
			'iso3'    => 'smr',
			'name_en' => 'San Marino',
			'name_de' => 'San Marino',
		],
		'no' => [
			'iso3'    => 'nor',
			'name_en' => 'Norway',
			'name_de' => 'Norwegen',
		],
		'tr' => [
			'iso3'    => 'tur',
			'name_en' => 'Turkey',
			'name_de' => 'Türkei',
		],
		'by' => [
			'iso3'    => 'blr',
			'name_en' => 'Belarus',
			'name_de' => 'Belarus',
		],
		'ua' => [
			'iso3'    => 'ukr',
			'name_en' => 'Ukraine',
			'name_de' => 'Ukraine',
		],
		'md' => [
			'iso3'    => 'mda',
			'name_en' => 'Moldova',
			'name_de' => 'Moldau',
		],
		'rs' => [
			'iso3'    => 'srb',
			'name_en' => 'Serbia',
			'name_de' => 'Serbien',
		],
		'ba' => [
			'iso3'    => 'bih',
			'name_en' => 'Bosnia and Herzegovina',
			'name_de' => 'Bosnien und Herzegowina',
		],
		'ge' => [
			'iso3'    => 'geo',
			'name_en' => 'Georgia',
			'name_de' => 'Georgien',
		],
		'mc' => [
			'iso3'    => 'mco',
			'name_en' => 'Monaco',
			'name_de' => 'Monaco',
		],
		'bg' => [
			'iso3'    => 'bgr',
			'name_en' => 'Bulgaria',
			'name_de' => 'Bulgarien',
		],
		'me' => [
			'iso3'    => 'mne',
			'name_en' => 'Montenegro',
			'name_de' => 'Montenegro',
		],
		'gb' => [
			'iso3'    => 'gbr',
			'name_en' => 'United Kingdom',
			'name_de' => 'Vereinigtes Königreich',
		],
		'us' => [
			'iso3'    => 'usa',
			'name_en' => 'United States of America',
			'name_de' => 'Vereinigte Staaten von Amerika',
		],
		'ca' => [
			'iso3'    => 'can',
			'name_en' => 'Canada',
			'name_de' => 'Kanada',
		],
	];

	/**
	 * Return country data based on the given country code (ISO).
	 *
	 * @since 1.6.0
	 *
	 * @param string $country_code Country code (ISO 3166 ALPHA-2/3).
	 *
	 * @return mixed[]|bool Country data or false if not found.
	 */
	public static function get_country_data( $country_code ) {
		$country_code = strtolower( $country_code );

		if ( isset( self::COUNTRIES[ $country_code ] ) ) {
			return self::COUNTRIES[ $country_code ];
		}

		$index = array_search( $country_code, array_column( self::COUNTRIES, 'iso3' ), true );
		if ( false !== $index ) {
			return self::COUNTRIES[ array_keys( self::COUNTRIES )[ $index ] ];
		}

		return false;
	} // get_country_data

} // Geo_Data
