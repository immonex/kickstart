# Einrichtung

Bei aktiviertem Kickstart-Plugin sind die zugehörigen Inhalte und Optionen in der Hauptnavigation des WordPress-Admin-Backends unter ***immonex*** zusammengefasst.

![WordPress-Backend-Navigation](../assets/scst-options-1.gif)

Der hier enthaltene Link ***Einstellungen*** führt zur zentralen Optionsseite für das **Kickstart-Basisplugin** und - sofern installiert - hierauf aufbauende [Add-ons](/add-ons):

![Plugin- und Add-on-Optionen](../assets/scst-options-2.gif)

## Einstellungen

Die Einstellungsseite ist in mehrere Tabs mit thematisch gruppierten Optionen unterteilt, wobei die vorderen das Kickstart-Plugin selbst betreffen. Sind [Add-ons](/add-ons) installiert, folgt jeweils ein zusätzlicher Tab pro Erweiterung.

Die meisten Optionen sind selbsterklärend oder mit einer Beschreibung versehen. Hier einige ergänzende Details zu zentralen Einstellungsmöglichkeiten:

### Allgemein

#### Grundeinstellungen

##### Design & Struktur

###### Skin

Ein so genanntes [Skin](/anpassung-erweiterung/skins) bildet die Grundlage für individuelle Anpassungen und umfasst alle Dateien, die für die **Ausgabe und Darstellung** der vom Plugin bereitgestellten Komponenten im **Website-Frontend** maßgeblich sind (Layoutvorlagen, Stile, Ausgabelogik etc.).

Die Auswahl eines alternativen Skins kann also eine vollkommen andere Form der Ausgabe von Immobilienlisten und -detailseiten bewirken. Hierunter fällt nicht nur die grundlegende Optik, sondern u. a. auch der Umfang der angezeigten Daten sowie die Interaktionsmöglichkeiten der Website-Besucher.

Das aktuell mitgelieferte [Standard-Skin "Quiwi"](/anpassung-erweiterung/standard-skin) basiert auf dem optisch ansprechenden und "leichtgewichtigen" Frontend-Framework [UIkit](https://getuikit.com/). [Kickstart-Add-ons](/add-ons) können wiederum Skins für ihre eigenen Frontend-Module mitbringen, die dann in den jeweiligen Add-on-Options-Tabs zur Auswahl stehen.

Detaillierte Infos zur Anpassung vorhandener und Entwicklung eigener Skins sind unter [Anpassung & Erweiterung](/anpassung-erweiterung/skins) zu finden.

##### Rechtliches

Firma und Adresse können in bestimmten Mail-Vorlagen verwendet werden (z. B. Widerrufs-Eingangsbestätigung).

#### E-Mail

Wie die Spamschutz-Optionen sind auch die Standardvorgaben für die plugin-interne Generierung und den Versand von E-Mails zunächst nur für die Eingangsbestätigungen und Admin-Benachrichtigungen beim Eingang neuer Widerrufserklärungen relevant.

!> Ist ein *SMTP-Plugin* im Einsatz, **könnten** Angaben wie Absendername oder -adresse eventuell unmittelbar vor dem Versand von diesem überschrieben werden. In diesem Fall sollten die entsprechenden Einstellungen des SMTP-Plugins überprüft und ggf. angepasst werden.

##### Signatur

In der Mail-Signatur können neben HTML-formatierten Inhalten auch [Twig-3-Variablen](https://twig.symfony.com/doc/3.x/templates.html) (`{{ variablenname }}`) verwendet werden: Mit `{{ default_signature }}` kann bspw. eine Standardsignatur eingebunden werden, die den Website-Titel (inkl. Link) sowie die in den Grundeinstellungen hinterlegten Firmen- und Adressangaben enthält.

Weitere Variablen sind in den den jeweiligen Mail-Tabs gelistet (***Widerruf → Admin-Benachrichtigung*** und ***Widerruf → Eingangsbestätigung***).

#### Farben

→ siehe [Anpassung & Erweiterung / Farben](/anpassung-erweiterung/farben)

#### Benutzereinwilligung

Da für die Nutzung/Einbettung externer Dienste (Karten, Ortsauswahl/Geocodierung, Videos, virtuelle Touren etc.) hinsichtlich der [EU-DSGVO](https://de.wikipedia.org/wiki/Datenschutz-Grundverordnung) die **vorherige** Einholung einer expliziten Zustimmung durch die Website-Besucher erforderlich sein **kann**, ist diese standardmäßig aktiviert.

![Zustimmung zur Einbindung von OpenStreetMap-Karten](../assets/scst-osm-map-consent.png)\
Zustimmung zur OpenStreetMap-Nutzung (passender Alternativtext bei alternativen Diensten wie Google Maps etc.)

Die Zustimmung zur Nutzung eines Dienstes gilt hierbei für alle Dienste der gleichen Art und wird in Form eines **Cookies** gespeichert, das - abhängig von den Browser-Einstellungen des Nutzers - für 24 Stunden gültig ist.

!> **Keine Panik!** Hierbei handelt es sich **nicht** um *Tracking-Cookies*, für die gemäß DSGVO eine separate Einwilligung einzuholen wäre!

#### SEO/GEO/Teilen

Kickstart unterstützt von Haus aus die für **Suchmaschinen- und KI-Crawler** optimierte Veröffentlichung von Immobilien-Angeboten (*Search Engine Optimization* – *SEO* bzw. *Generative Engine Optimization* – *GEO*).

Eine wichtige Grundlage hierfür stellen vom Plugin (optional) generierte *strukturierte Daten* gemäß dem [Schema.org](https://schema.org/)-Regelwerk dar, die gemeinhin auch als *Schema Markup* bezeichnet werden. Hierbei werden die Objekt-Kerndaten in einer standardisierten Form mit weiteren relevanten Angaben (Standort, Agentur, Ansprechpartner, Videos, virtuelle Tour etc.) verknüpft und in einem maschinenlesbaren Format ([JSON-LD](https://json-ld.org/)) in den Quellcode der Immobilien-Listen und -Detailansichten eingebunden.

Zur Optimierung der Darstellung von Links in **sozialen bzw. Business-Netzwerken**, Instant-Messaging-Diensten & Co. (Facebook, X – vormals Twitter, LinkedIn, Slack, WhatsApp etc.) werden in Immobilien-Listen- und Detailseiten spezielle *Meta-Tags* ([Open Graph](https://ogp.me/), [Twitter Cards](https://developer.x.com/en/docs/twitter-for-websites/cards/guides/getting-started)) eingebunden, sofern die betr. Optionen aktiviert sind.

Werden bereits themeseitig oder von anderen Plugins (z. B. SEO) Meta-Tags mit identischen Namensattributen eingefügt, werden diese gem. der Standardvorgabe durch die noch nicht vorhandenen, vom Kickstart-Plugin generierten Tags ergänzt. Alternativ kann aber auch die Ersetzung vorhandener oder das Einfügen aller Tags – unabhängig von bereits vorhandenen – eingestellt werden.

#### Integrationen

##### Google

###### Google Maps API Key

Für die Nutzung der Google-Maps-Dienste ist ein **passender** API-Schlüssel erforderlich, der im gleichnamigen Abschnitt hinterlegt wird. Für diesen müssen neben der **Maps-JavaScript-API** auch die **Places- und Embed-APIs** aktiviert sein.

##### Cloudflare Turnstile

[Cloudflare Turnstile](https://www.cloudflare.com/de-de/application-services/products/turnstile/) ist eine einfache, (im Free-Tarif) kostenlose Alternative zu CAPTCHAs, mit der Bots erkannt und so Formulare vor Spam und anderen Formen des Missbrauchs geschützt werden können.

Für den Einsatz sind ein [Cloudflare-Benutzerkonto](https://developers.cloudflare.com/fundamentals/account/create-account/) sowie ein [**Turnstile**-Widget](https://developers.cloudflare.com/turnstile/get-started/) (**nicht** WordPress-Widget 😉) erforderlich, das **speziell für die Website** (*Hostname*) angelegt wurde.

Im Rahmen der Widget-Erstellung werden auch die für die Plugin-Optionen benötigten *Site- und Secret Keys* generiert.

Der Einsatz von Turnstile wird in der Praxis datenschutzrechtlich meist auf das berechtigte Interesse (Art. 6 Abs. 1 lit. f DSGVO) gestützt, um Websites vor Bots, Spam und automatisierten Angriffen zu schützen. Eine „automatische“ Rechtssicherheit kann man hieraus allerdings nicht ableiten, d. h. Website-Betreiber müssen die Voraussetzungen im vorab prüfen und dokumentieren.

Hierzu gehört ein entsprechender Abschnitt in der **Datenschutzerklärung** der Website ([Details und Mustertext bei eRecht24](https://www.e-recht24.de/dsg/13110-cloudflare-turnstile.html)).

Zudem wird ein entsprechender – in den Plugin-Optionen anpassbarer – Hinweis an die allgemeinen Datenschutz-Informationen angehängt, die in u. a. in allen Kontaktformularen enthalten sein müssen.

?> Bei den Kickstart-Formularen werden die Turnstile-Widgets erst **nach dem Klick auf den Absende-Button** eingebunden und aktiviert, d. h. es werden keinerlei Daten übertragen, bevor der Formularnutzer hierüber informiert wurde.

Für jedes Formular mit entsprechender Unterstüzung ist eine separate Aktivierung erforderlich:

- [Widerrufsformular](/komponenten/widerrufsformular): ***immonex → Einstellungen → Widerruf → (Tab) Formular/Allgemein → (Abschnitt) Formular-Spamschutz***
- [Kontakt- und Anfrageformulare](https://docs.immonex.de/kickstart-team/#/komponenten/kontaktformular) des Team-Add-ons: ***immonex → Team → (Tab) Kontaktformular → (Abschnitt) Spamschutz***

![Screenshot: Turnstile-Aktivierung für Kontaktformulare des Team-Add-ons](../assets/scst-turnstile-aktivierung-add-on-tab.webp)

#### Performance

Mit der Aktivierung der Optionen im *Performance*-Tab können die Rendering-Zeiten der immobilienbezogenen Frontend-Elemente deutlich verbessert werden, insbesondere wenn eine Objekt-Cache-Lösung wie *Redis* oder *Memcached* im Einsatz ist.

Voraussetzungen für die Nutzung eines Objekt-Caches sind die entsprechende Unterstützung innerhalb der **Hosting-Umgebnung** sowie die Installation eines passenden Cache-Plugins (z. B. [Redis Object Cache](https://de.wordpress.org/plugins/redis-cache/) oder [Cachify](https://de.wordpress.org/plugins/cachify/)).

### Listen

#### Allgemein

##### Immobilien-Übersicht

Als **primäre Übersichtsseite** und Ausgabeziel für zugehörige Suchergebnisse fungiert – sofern aktiviert – das sog. [*Standard-Archiv* für Immobilienbeiträge](/beitragsarten-taxonomien#immobilien-beiträge).

Soll stattdessen eine bestimmte **Seite** aufgerufen werden, die den [Listen-Shortcode `[inx-property-list]`](/komponenten/liste) enthält, kann diese entweder hier ausgewählt oder in Form der ID über das [Suchformular-Shortcode-Attribut `results-page-id`](/komponenten/suchformular#attribute) festgelegt werden.

Neben einer regulären Seite kann auch ein *alternatives Archiv* für Immobilienbeiträge verwendet werden, das vom Theme oder einem anderen Plugin (bspw. Page/Site Builder) bereitgestellt wird. Die passende Auswahloption ist in diesem Fall `keine (Theme-Template verwenden)`.

?> Enthält die Seite, in die das [Suchformular](/komponenten/suchformular) eingebunden ist, auch eine [Listenansicht](/komponenten/liste), wird diese automatisch für die Ausgabe der Ergebnisse beim Klick auf den Suchbutton verwendet, sofern keine alternative Zielseite per Shortcode-Attribut `results-page-id` definiert wurde.

##### Archiv

Die o. g. [*Standard-Archivseite* für Immobilienbeiträge](/beitragsarten-taxonomien?id=immobilien-beiträge) kann auch deaktiviert werden. In diesem Fall sind auch die Archive der [zugehörigen Taxonomien](/beitragsarten-taxonomien?id=taxonomie-archive) nicht mehr verfügbar.

#### Seitennavigation

Die [Seitennavigation](/komponenten/seitennavigation) von Immobilienlisten wird mit den [WordPress-internen Paginierungsfunktionen](https://codex.wordpress.org/Pagination) gerendert. In den meisten Fällen wird so eine einheitliche Optik innerhalb der gesamten Website gewährleistet, die vom **aktiven Theme** vorgegeben wird.

Ist das **nicht** der Fall, kann per Auswahl des Stils *Kickstart (Standard)* eine einfache, optisch ansprechende Variante verwendet werden:

![Screenshot: Seitennavigation mit Kickstart-Standardstil](../assets/scst-standard-style-pagination.png)

Bei Bedarf können zudem die Standardwerte bestimmter Parameter (z. B. Anzahl der Seitenzahlen, Bezeichnungen der Vor/Zurück-Links etc.) aber auch durch individuelle Angaben im zugehörigen Optionstab oder mittels [Shortcode-Attributen](/komponenten/seitennavigation?id=attribute) überschrieben werden.

#### Übersichtskarten

![Übersichtskarte mit Immobilien-Standortmarkern (OpenStreetMap)](../assets/scst-property-map-1.png)\
Übersichtskarte mit Immobilien-Standortmarkern (OpenStreetMap)

Eine Karte mit den Standorten der aktuellen Immobilien-Angebote kann in Form einer JavaScript-Komponente auf Basis der [OpenLayers-Bibliothek](https://de.wikipedia.org/wiki/OpenLayers) in beliebige Seiten eingebunden werden. Als Quellen für die Geodaten werden die folgenden Anbieter/Dienste unterstützt:

- OpenStreetMap ([openstreetmap.de](https://www.openstreetmap.de/)/[openstreetmap.org](https://www.openstreetmap.org/))
- [OpenTopoMap](https://opentopomap.org/) ([OSM-Wiki](https://wiki.openstreetmap.org/wiki/DE:OpenTopoMap))
- [Google Maps JavaScript API](https://developers.google.com/maps/documentation/javascript/overview?hl=de)

##### Kartentyp

Mit der Auswahl des Kartentyps wird die Darstellung der Karte bestimmt: Standard ist hierbei die *klassische Straßenkartenansicht*, alternativ kann aber auch eine *topographische* oder *Hybrid-Ansicht* mit Satellitenbildern und einer Straßenkarten-Ebene darüber aktiviert werden.

![Topographische Karte mit Immobilien-Standortmarkern (Google Maps Terrain)](../assets/scst-property-map-2.png)\
Topographische Karte mit Höhenrelief (Google Maps *Terrain*)

![Satellitenbilder mit Straßenkartenebene (Google Maps Hybrid)](../assets/scst-property-map-3.png)\
Kombinierte Satelliten- und Straßenkartenansicht (Google Maps *Hybrid*)

In der [Standard-Übersichtsseite (Archiv)](/beitragsarten-taxonomien#immobilien-beiträge) der Immobilienbeiträge ist die Karte immer enthalten, sofern ein Kartentyp ausgewählt wurde.

##### Koordinaten, Zoomstufe und Auto-Kartengrenzen

Kartenmittelpunkt und Zoom werden normalerweise anhand der enthaltenen Immobilien-Standortmarker **automatisch ermittelt**.

Wird die betr. Option (***Auto-Kartengrenzen***) deaktiviert, kann alternativ mit den im gleichen Optionstab angegebenen Koordinaten des Zentrums und einem Zoomwert auch ein fixer Kartenausschnitt definiert werden.

Weitere Infos hier: [Immobilien-Übersichtskarten](/komponenten/karte)

##### Clustering

Die in den Übersichtskarten enthaltenen Immobilien-Standortmarker werden – abhängig von der aktuellen Zoomstufe der Karte – zusammengefasst, wenn deren Abstand zueinander kleiner oder gleich dem hierfür in den Plugin-Optionen festgelegten Wert in Pixeln ist (Standard: *50*).

In der Praxis ist der Fall relativ selten, aber sind in einer Region sehr viele Angebote vorhanden, kann es mitunter vorkommen, dass sich mehrere *Cluster-Marker-Icons* an einer bestimmten Stelle überlagern. Hierfür kann optional ein Mindestabstand eingestellt werden (ebenfalls in Pixeln). Die betreffenden Marker werden dann entsprechend verschoben, auch wenn die Position dann nicht mehr exakt mit dem Zentrum aller enthaltenen Einzelmarker übereinstimmt.

Optional besteht auch die Möglichkeit, das Clustering zu deaktivieren, was aber nur in Ausnahmefällen sinnvoll ist.

### Detailansicht

#### Allgemein

##### Immobilien-Detailseite

Im [Standard-Skin](/anpassung-erweiterung/standard-skin) ist eine **auf Code-Basis anpassbare** Seitenvorlage (*Single Post Template*) für Immobilien-Beiträge enthalten, die alle relevanten Inhalte (Beschreibungstexte, Grunddaten, Preise, Ausstattungsmerkmale, Lage, Fotogalerie, Grundrisse etc.) umfasst.

Als Alternative kann auch hierfür – analog zur Übersicht – eine **Seite als Vorlage** ausgewählt werden, die [Shortcodes für die Einbindung der Immobilien-Details](einbindung#immobilien-details) enthält. Gleiches gilt für die auszuwählende Option zur Nutzung eines alternativen *Single Post Templates*, das vom Theme oder einem anderen Plugin registriert wird: `keine (Theme-Template verwenden)`

##### Vor/Zurück-Navigation

Mit dieser Option können Verfügbarkeit und Umfang der Navigation im Footer-Bereich der Detailansicht festgelegt werden: Mit der Standardvorgabe (*in Suchergebnissen*) ist hierüber ein direkter Wechsel zwischen Immobilien möglich (vor/zurück und optional auch erstes/letztes Angebot), die Teil einer **Auswahl** anhand von bestimmten Suchkriterien sind.

Alternativ kann diese Navigationsmöglichkeit auch generell aktiviert oder deaktiviert werden, wobei der Footer in letzterem Fall nur einen Link zur Übersicht enthält.

![Footer mit Immobilien-Vor-Zurück-Navibation](../assets/scst-immobilien-vor-zurueck-navigation.webp)\
Beispiel: Immobilien-Beitragsnavigation bei Auswahl von *in Suchergebnissen (inkl. erste/letzte Immobilie)*

Bei Einbindung des Footers per [Shortcode](/komponenten/detailansicht?id=footer) oder Page-Builder-Add-on kann die Vor/Zurück-Navigation auch individuell konfiguriert werden.

##### Link-Konvertierung

Unmittelbar vor der Ausgabe werden die in den Beschreibungstexten der Immobilien-Detailseiten enthaltenen URLs und E-Mail-Adressen normalerweise in Links konvertiert. Bei der Standardvorgabe dieser Option (*ja, inkl. E-Mail-Adressen*) werden Video-URLs (YouTube/Vimeo) hiervon ausgenommen, da über diese im Regelfall vom WordPress-Kernsysten direkt entsprechende Player eingebettet werden.

Die automatische Videoplayer-Einbettung kann durch Auswahl einer alternativen Option unterbunden werden. Zudem kann die Link-Konvertierung auch komplett deaktiviert werden.

##### Verkäufer-/Innenprovision anzeigen

Die Verkäufer- bzw. Innenprovision ist für Immobilien-Angebote eher weniger relevant und wird daher in den [Immobilien-Detailansichten](/komponenten/detailansicht) standardmäßig **nicht** angezeigt. Diese Option ermöglicht die Berücksichtigung bei der Ausgabe, falls nötig.

#### Galerie

Die Optionen in diesem Tab beziehen sich – sofern vom ausgewählten [Skin](/anpassung-erweiterung/skins) unterstützt – auf die **primäre Galerie**, die aus einem *Bild-Slider-Element* und einer zugehörigen *Thumbnail-Navigation* (Miniaturansichten) besteht.

##### Galeriebild-Links

Sofern aktiviert (Standardvorgabe), sind die Hauptbilder der Galerien in den Immobilien-Detailseiten mit den entsprechenden Großansichten verlinkt, die im Regelfall in einer *Lightbox* angezeigt werden.

##### Lightbox

Im Überschneidungen mit entsprechenden Funktionalitäten des Themes oder anderer Plugins zu vermeiden, ist die Kickstart-Lightbox-Funktion **standardmäßig deaktiviert**.

Die Aktivierung erfolgt mit der **Auswahl einer Animationsart**.

Die integrierte Lightbox-Ansicht unterstützt nur reine Bildinhalte, Videos oder virtuelle Touren etc. sind hier nicht enthalten.

##### Ken-Burns-Effekt (KBE)

Der sogenannte [Ken-Burns-Effekt](https://de.wikipedia.org/wiki/Ken_Burns) ist eine spezielle Form der Animation, bei der ein Bild langsam gezoomt und verschoben wird. Diese Option ist gemäß Standardvorgabe aktiv, der Effekt wird im Frontend aber nur bei Bildern/Fotos mit einem **passenden Seitenverhältnis** angewendet.

##### KBE-Darstellungsmodus

Bei aktiviertem Ken-Burns-Effekt kann die zugehörige Art der Darstellung ausgewählt werden:

Ein komplett ausgefülltes *Container-Element* (Bildslider) wirkt im Regelfall optisch ansprechender, allerdings können manche Bilder hierbei nach der Animation horizontal "zugeschnitten" dargestellt werden. Der Grad dieses Zuschnitts ist abhängig von den unterschiedlichen Seitenverhältnissen der jeweiligen Galeriebilder.

Alternativ können die Bilder nach der Animationsphase auch generell vollständig angezeigt werden. In diesem Fall können leere Flächen am oberen und/oder unteren Rand des Container-Elements entstehen, deren Größe sich ebenfalls aus dem Seitenverhältnis der **anderen** Bildern der Galerie ergibt.

#### Standortkarte

Die Möglichkeiten zur Visualisierung des Standorts in der Detailansicht einer Immobilie entsprechen weitgehend denen der [Übersichtskarten](#Übersichtskarten). Als Alternative zur punktgenauen Darstellung per Marker werden hier auch *Umgebungskarten* unterstützt, bei denen nur der Ort bzw. Stadtteil hervorgehoben ist, in dem sich das Objekt befindet ([Google Maps Embed API](https://developers.google.com/maps/documentation/embed/get-started?hl=de)).

Die Plugin-Optionen sehen bei Karten mit **Standortmarkern** zwei Infotexte für die Ausgabe in einem Infofenster-Overlay innerhalb der Karte oder in Form eines kurzen Hinweises unterhalb der Karte vor. (Normalerweise ist einer hiervon ausreichend.)

Bei via iFrame eingebundenen Umgebungskarten (Ort oder Stadtteil) ist hingegen nur der *Ortsteilkarten-Hinweis* relevant.

##### Beispiele

![OpenStreetMap-basierte Standortkarte](../assets/scst-osm-map.gif)\
OpenStreetMap/OpenLayers-basierte Straßenkarte mit Standortmarker

![Google-Maps-basierte Standortkarte](../assets/scst-google-map.gif)\
Google-Maps-Straßenkarte mit Standortmarker

![topographische Google-Maps-Standortkarte](../assets/scst-google-map-terrain.gif)\
topographische Google-Maps-*Terrain*-Straßenkarte mit Standortmarker

![Google-Maps-Umgebungskarte mit Ort/Stadtteil](../assets/scst-google-embed-map.gif)\
Google-Maps-Umgebungskarte mit Ort oder Stadtteil (iFrame)

### Suche

#### Allgemein

##### Dynamische Aktualisierung

Enthält eine Seite neben einem [Immobilien-Suchformular](/komponenten/suchformular) auch eine zugehörige [Listenansicht](/komponenten/liste) (inkl. Seitennavigation und Auswahl der Sortierreihenfolge) und/oder [Standort-Übersichtskarte](/komponenten/karte), können die Inhalte dieser Komponenten dynamisch aktualisiert werden, wenn die Suchparameter verändert werden.

![Plugin-Optionen: Immobiliensuche](../assets/scst-options-property-search.gif)

Ist diese Option aktiviert, gilt sie global: Auf allen Seiten mit Suchformular wirken sich Änderungen der Parameter auf alle anderen hier enthaltenen Kickstart-Frontend-Komponenten aus. Sollen stattdessen nur bestimmte Listen oder Karten auf einzelnen Seiten dynamisch aktualisiert werden, kann hierfür das Attribut `dynamic-update` des [Suchformular-Shortcodes](/komponenten/suchformular) mit den IDs der entsprechenden Elemente verwendet werden:

`[inx-search-form dynamic-update="inx-property-list, inx-property-map"]`

#### Umkreissuche

##### Autovervollständigung

Für die Auswahl der Orte, die als Ausgangspunkt für die **Umkreissuche** im erweiterten [Immobilien-Suchformular](/komponenten/suchformular) fungieren, kann auf die APIs von [Photon](https://photon.komoot.io/) ([OpenStreetMap](https://www.openstreetmap.de/)) oder [Google Places API](https://developers.google.com/maps/documentation/places/web-service/autocomplete) zurückgegriffen werden.

Die Google-Variante beschränkt sich bei der Suche nach (bzw. Autovervollständigung von) Ortsnamen standardmäßig auf die Länder Deutschland, Österreich, Schweiz, Belgien und die Niederlande (→ *de, at, ch, be, nl*).

Eine Anpassung dieser Vorgabe ist per Attribut `autocomplete-countries` des [Suchformular-Shortcodes](/komponenten/suchformular#attribute) `[inx-search-form]` oder über den Filter-Hook [inx-search-form-elements](/anpassung-erweiterung/filter-inx-search-form-elements) in Form einer kommagetrennten [Ländercode-Liste (ISO alpha-2)](https://www.nationsonline.org/oneworld/countrycodes.htm) möglich, Beispiel:

`[inx-search-form autocomplete-countries="de,at,ch,lu,be,fr"]`

Bei Nutzung der alternativen [Photon](https://photon.komoot.io/)-API kommen im Rahmen der *Standardvorgabe* noch folgende Länder hinzu: Luxemburg, Frankreich, Dänemark, Polen, Spanien, Portugal, Italien und Griechenland. Darüber hinaus erfolgt hier auch eine Sortierung der Ortsvorschläge anhand der Position des zugehörigen Landes in der *ISO-Code-Liste* (→ *de, at, ch, lu, be, fr, nl, dk, pl, es, pt, it, gr*).

Bei der Photon-basierten Ortssuche gibt es noch zwei weitere Besonderheiten:

Der Ländername wird bei allen Städten/Orten angehangen, wenn das jeweilige Land bzw. dessen ISO-Code **nicht** mit dem ersten Code in der o. g. Liste übereinstimmt:

- München
- Nesselwang
- Salzburg, Österreich
- Innsbruck, Österreich
- Basel, Schweiz

Außerdem können die Abfrageergebnisse hier mittels [OpenStreetMap-Place-Tags](https://wiki.openstreetmap.org/wiki/DE&colon;Key&colon;place) gefiltert und ebenfalls sortiert werden. Das Shortcode-Attribut heißt in diesem Fall `autocomplete-osm-place-tags` (Standard: *city, town, village, borough, suburb*):

`[inx-search-form autocomplete-place-tags="city,village"]`

Die Umkreissuche kann generell deaktiviert werden, indem bei *Autovervollständigung* die Option `keine` ausgewählt wird.

### Widerruf

#### Formular/Allgemein

Soll die plugin-interne Widerrufsverarbeitung gem. [§ 356a BGB](https://www.gesetze-im-internet.de/bgb/__356a.html) (inkl. individuellem Beitragstyp für die Speicherung der Widerrufserklärungen) eingesetzt werden, muss diese im Subtab ***Formular/Allgemein*** aktiviert werden.

##### Formular-Spamschutz

Zum Schutz des Formulars vor Spam und Bots kann neben den klassischen Honeypot-Feldern und einer Zeitschwelle auch die Integration von [Cloudflare Turnstile](https://www.cloudflare.com/de-de/products/turnstile/) eingesetzt werden.

Voraussetzung hierfür ist, dass im [gleichnamigen Abschnitt](/schnellstart/einrichtung?id=cloudflare-turnstile) des Subtabs *Allgemein → Integrationen* passende Site- und Secret-Keys hinterlegt sind.

Hier kann auch der zugehörige Hinweistext angepasst werden, der automatisch an den Datenschutz-Hinweis des Widerrufsformulars angehängt wird.

#### Admin-Benachrichtigung/Eingangsbestätigung

Der Versand von Eingangsbestätigungen und Admin-Benachrichtigungen bei Eingang neuer Widerrufserklärungen ist beim *digitalen Widerrufsprozess* obligatorisch. Die Inhalte dieser Mails können in den gleichnamigen Untertabs angepasst werden, die erweiterte Mail-Konfiguration erfolgt anhand der Standardvorgaben unter [***Allgemein → E-Mail***](#e-mail).

### Titelformen (Slugs)

Die im gleichnamigen Tab anpassbaren **Slugs** bilden die Basis für die Generierung "suchmaschinenfreundlicher" URLs (Permalinks) von Immobilien-Archiv- und Detailseiten (z. B. `domain.tld/immobilien/` oder `domain.tld/immobilien/eine-wahrhaft-schraege-villa/`) sowie von Taxonomie-Archiven. Sind [Kickstart-Add-ons](/add-ons) installiert, die eigene Beitragsarten (*Custom Post Types*) und/oder Taxonomien ergänzen, sind deren Slugs ebenfalls hier anpassbar.

Es handelt sich hierbei um Angaben in der **Hauptsprache** der Website. In [mehrsprachigen Umgebungen](/anpassung-erweiterung/uebersetzung-mehrsprachigkeit#mehrsprachige-websites) kann eine Übersetzung mit dem hierfür eingesetzten Erweiterung erfolgen. Von Kickstart unterstützt werden hier Polylang (Pro) und WPML.

!> Die Änderung der vorgegebenen Slugs ist normalerweise nur in Sonderfällen notwendig, bspw. bei einer Umstellung der (Haupt)Sprache der Website.