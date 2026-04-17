/**
 * Philippines Province → Cities map + J&T Express shipping rates
 * Origin: Santa Maria, Bulacan
 * Rates are ESTIMATES for COD reminder only.
 * Format: { province: { label, fee, cities: [] } }
 */
const PH_PROVINCES = {
    "ABRA": {
        label: "Abra",
        fee: "₱70–₱110",
        cities: ["Bangued","Boliney","Bucay","Bucloc","Daguioman","Danglas","Dolores","La Paz","Lacub","Lagangilang","Lagayan","Langiden","Licuan-Baay","Luba","Malibcong","Manabo","Penarrubia","Pidigan","Pilar","Sallapadan","San Isidro","San Juan","San Quintin","Tayum","Tineg","Tubo","Villaviciosa"]
    },
    "AGUSAN DEL NORTE": {
        label: "Agusan del Norte",
        fee: "₱95",
        cities: ["Buenavista","Butuan City","Cabadbaran City","Carmen","Jabonga","Kitcharao","Las Nieves","Magallanes","Nasipit","Remedios T. Romualdez","Santiago","Tubay"]
    },
    "AGUSAN DEL SUR": {
        label: "Agusan del Sur",
        fee: "₱95",
        cities: ["Bayugan City","Bunawan","Esperanza","La Paz","Loreto","Prosperidad","Rosario","San Francisco","San Luis","Santa Josefa","Talacogon","Trento","Veruela"]
    },
    "AKLAN": {
        label: "Aklan",
        fee: "₱90",
        cities: ["Altavas","Balete","Banga","Batan","Buruanga","Ibajay","Kalibo","Lezo","Libacao","Madalag","Makato","Malay","Malinao","Nabas","New Washington","Numancia","Tangalan"]
    },
    "ALBAY": {
        label: "Albay",
        fee: "₱70",
        cities: ["Bacacay","Camalig","Daraga","Guinobatan","Jovellar","Legazpi City","Libon","Ligao City","Malilipot","Malinao","Manito","Oas","Pio Duran","Rapu-Rapu","Santo Domingo","Tabaco City","Tiwi"]
    },
    "ANTIQUE": {
        label: "Antique",
        fee: "₱90",
        cities: ["Anini-y","Barbaza","Belison","Bugasong","Caluya","Culasi","Hamtic","Laua-an","Libertad","Pandan","Patnongon","San Jose de Buenavista","San Remigio","Sebaste","Sibalom","Tibiao","Tobias Fornier","Valderrama"]
    },
    "APAYAO": {
        label: "Apayao",
        fee: "₱110",
        cities: ["Calanasan","Conner","Flora","Kabugao","Luna","Pudtol","Santa Marcela"]
    },
    "AURORA": {
        label: "Aurora",
        fee: "₱70",
        cities: ["Baler","Casiguran","Dilasag","Dinalungan","Dingalan","Dipaculao","Maria Aurora","San Luis"]
    },
    "BASILAN": {
        label: "Basilan",
        fee: "₱110",
        cities: ["Akbar","Al-Barka","Hadji Mohammad Ajul","Hadji Muhtamad","Isabela City","Lantawan","Maluso","Sumisip","Tabuan-Lasa","Tipo-Tipo","Tuburan","Ungkaya Pukan"]
    },
    "BATAAN": {
        label: "Bataan",
        fee: "₱70",
        cities: ["Abucay","Bagac","Balanga City","Dinalupihan","Hermosa","Limay","Mariveles","Morong","Orani","Orion","Pilar","Samal"]
    },
    "BATANES": {
        label: "Batanes",
        fee: "₱110",
        cities: ["Basco","Itbayat","Ivana","Mahatao","Sabtang","Uyugan"]
    },
    "BATANGAS": {
        label: "Batangas",
        fee: "₱70",
        cities: ["Agoncillo","Alitagtag","Balayan","Balete","Batangas City","Bauan","Calaca","Calatagan","Cuenca","Ibaan","Laurel","Lemery","Lian","Lipa City","Lobo","Mabini","Malvar","Mataas na Kahoy","Nasugbu","Padre Garcia","Rosario","San Jose","San Juan","San Luis","San Nicolas","San Pascual","Santa Teresita","Santo Tomas","Taal","Talisay","Tanauan City","Taysan","Tingloy","Tuy"]
    },
    "BENGUET": {
        label: "Benguet",
        fee: "₱70",
        cities: ["Atok","Baguio City","Bakun","Bokod","Buguias","Itogon","Kabayan","Kapangan","Kibungan","La Trinidad","Mankayan","Sablan","Tuba","Tublay"]
    },
    "BILIRAN": {
        label: "Biliran",
        fee: "₱90",
        cities: ["Almeria","Biliran","Cabucgayan","Caibiran","Culaba","Kawayan","Maripipi","Naval"]
    },
    "BOHOL": {
        label: "Bohol",
        fee: "₱90",
        cities: ["Alburquerque","Alicia","Anda","Antequera","Baclayon","Balilihan","Batuan","Bien Unido","Bilar","Buenavista","Calape","Candijay","Carmen","Catigbian","Clarin","Corella","Cortes","Dagohoy","Danao","Dauis","Dimiao","Duero","Garcia Hernandez","Guindulman","Inabanga","Jagna","Loon","Mabini","Maribojoc","Panglao","Pilar","President Carlos P. Garcia","Sagbayan","San Isidro","San Miguel","Sevilla","Sierra Bullones","Sikatuna","Tagbilaran City","Talibon","Trinidad","Tubigon","Ubay","Valencia"]
    },
    "BUKIDNON": {
        label: "Bukidnon",
        fee: "₱95",
        cities: ["Baungon","Cabanglasan","Dalwangan","Damulog","Don Carlos","Impasugong","Kadingilan","Kalilangan","Kibawe","Kitaotao","Lantapan","Libona","Malaybalay City","Malitbog","Manolo Fortich","Maramag","Pangantucan","Quezon","San Fernando","Sumilao","Talakag","Valencia City"]
    },
    "BULACAN": {
        label: "Bulacan",
        fee: "₱70",
        cities: ["Angat","Balagtas","Baliuag","Bocaue","Bulacan","Bustos","Calumpit","Doña Remedios Trinidad","Guiguinto","Hagonoy","Marilao","Malolos City","Meycauayan City","Norzagaray","Obando","Pandi","Paombong","Plaridel","Pulilan","San Ildefonso","San Jose del Monte City","San Miguel","San Rafael","Santa Maria"]
    },
    "CAGAYAN": {
        label: "Cagayan",
        fee: "₱70",
        cities: ["Abulug","Alcala","Allacapan","Amulung","Aparri","Baggao","Ballesteros","Buguey","Calayan","Camalaniugan","Claveria","Enrile","Gattaran","Gonzaga","Iguig","Lal-lo","Lasam","Lupi","Maddela","Mabatang","Pamplona","Peñablanca","Piat","Rizal","Sanchez-Mira","Santa Ana","Santa Praxedes","Santa Teresita","Santo Niño","Solana","Tuao","Tuguegarao City"]
    },
    "CAMARINES NORTE": {
        label: "Camarines Norte",
        fee: "₱70–₱110",
        cities: ["Basud","Capalonga","Daet","Jose Panganiban","Labo","Mercedes","Paracale","San Lorenzo Ruiz","San Vicente","Santa Elena","Talisay","Vinzons"]
    },
    "CAMARINES SUR": {
        label: "Camarines Sur",
        fee: "₱70",
        cities: ["Baao","Balatan","Bato","Bombon","Buhi","Bula","Cabusao","Calabanga","Camaligan","Canaman","Caramoan","Del Gallego","Gainza","Garchitorena","Goa","Iriga City","Lagonoy","Libmanan","Lupi","Magarao","Milaor","Minalabac","Nabua","Naga City","Ocampo","Pamplona","Pasacao","Pili","Presentacion","Ragay","Sagñay","San Fernando","San Jose","Sipocot","Siruma","Tigaon","Tinambac"]
    },
    "CAMIGUIN": {
        label: "Camiguin",
        fee: "₱110",
        cities: ["Catarman","Guinsiliban","Mahinog","Mambajao","Sagay"]
    },
    "CAPIZ": {
        label: "Capiz",
        fee: "₱90",
        cities: ["Cuartero","Dao","Dumalag","Dumarao","Ivisan","Jamindan","Ma-ayon","Mambusao","Panay","Panitian","Pilar","Pontevedra","President Roxas","Roxas City","Sapi-an","Sigma","Tapaz"]
    },
    "CATANDUANES": {
        label: "Catanduanes",
        fee: "₱70",
        cities: ["Bagamanoc","Baras","Bato","Caramoran","Gigmoto","Pandan","Panganiban","San Andres","San Miguel","Viga","Virac"]
    },
    "CAVITE": {
        label: "Cavite",
        fee: "₱70",
        cities: ["Alfonso","Amadeo","Bacoor City","Carmona","Cavite City","Dasmariñas City","General Emilio Aguinaldo","General Mariano Alvarez","General Trias City","Imus City","Indang","Kawit","Magallanes","Maragondon","Mendez","Naic","Noveleta","Rosario","Silang","Tagaytay City","Tanza","Ternate","Trece Martires City"]
    },
    "CEBU": {
        label: "Cebu",
        fee: "₱90",
        cities: ["Alcantara","Alcoy","Alegria","Aloguinsan","Argao","Asturias","Badian","Balamban","Bantayan","Barili","Bogo City","Boljoon","Borbon","Carcar City","Carmen","Catmon","Cebu City","Compostela","Consolacion","Cordova","Daanbantayan","Dalaguete","Danao City","Dumanjug","Ginatilan","Lapu-Lapu City","Liloan","Madridejos","Malabuyoc","Mandaue City","Medellin","Minglanilla","Moalboal","Naga City","Oslob","Pilar","Pinamungahan","Poro","Ronda","Samboan","San Fernando","San Francisco","San Remigio","Santa Fe","Santander","Sibonga","Sogod","Tabogon","Tabuelan","Talisay City","Toledo City","Tuburan","Tudela"]
    },
    "COTABATO (NORTH)": {
        label: "Cotabato (North Cotabato)",
        fee: "₱95",
        cities: ["Alamada","Aleosan","Antipas","Arakan","Banisilan","Carmen","Kabacan","Kidapawan City","Libungan","Magpet","Makilala","Matalam","Midsayap","M'lang","Pigkawayan","Pikit","President Roxas","Tulunan"]
    },
    "DAVAO DE ORO": {
        label: "Davao de Oro",
        fee: "₱95",
        cities: ["Compostela","Laak","Mabini","Maco","Maragusan","Mawab","Monkayo","Montevista","Nabunturan","New Bataan","Pantukan"]
    },
    "DAVAO DEL NORTE": {
        label: "Davao del Norte",
        fee: "₱95",
        cities: ["Asuncion","Braulio E. Dujali","Carmen","Kapalong","New Corella","Panabo City","San Isidro","Santo Tomas","Tagum City","Talaingod"]
    },
    "DAVAO DEL SUR": {
        label: "Davao del Sur",
        fee: "₱95",
        cities: ["Bansalan","Davao City","Digos City","Hagonoy","Kiblawan","Magsaysay","Malalag","Matanao","Padada","Santa Cruz","Sulop"]
    },
    "DAVAO OCCIDENTAL": {
        label: "Davao Occidental",
        fee: "₱95",
        cities: ["Don Marcelino","Jose Abad Santos","Malita","Santa Maria","Sarangani"]
    },
    "DAVAO ORIENTAL": {
        label: "Davao Oriental",
        fee: "₱95",
        cities: ["Baganga","Banaybanay","Boston","Caraga","Cateel","Governor Generoso","Lupon","Manay","Mati City","San Isidro","Tarragona"]
    },
    "DINAGAT ISLANDS": {
        label: "Dinagat Islands",
        fee: "₱110",
        cities: ["Basilisa","Cagdianao","Dinagat","Libjo","Loreto","San Jose","Tubajon"]
    },
    "COMPOSTELLA VALLEY": {
        label: "Compostela Valley (Davao de Oro)",
        fee: "No data — please contact us",
        cities: ["Compostela","Laak","Mabini","Maco","Maragusan","Mawab","Monkayo","Montevista","Nabunturan","New Bataan","Pantukan"]
    },
    "EASTERN SAMAR": {
        label: "Eastern Samar",
        fee: "₱90",
        cities: ["Arteche","Balangiga","Balangkayan","Borongan City","Can-avid","Dolores","General MacArthur","Giporlos","Guiuan","Hernani","Jipapad","Lawaan","Llorente","Maslog","Maydolong","Mercedes","Oras","Quinapondan","Salcedo","San Julian","San Policarpo","Sulat","Taft"]
    },
    "GUIMARAS": {
        label: "Guimaras",
        fee: "₱110",
        cities: ["Buenavista","Jordan","Nueva Valencia","San Lorenzo","Sibunag"]
    },
    "IFUGAO": {
        label: "Ifugao",
        fee: "₱70",
        cities: ["Aguinaldo","Alfonso Lista","Asipulo","Banaue","Hingyon","Hungduan","Kiangan","Lagawe","Lamut","Litayan","Mayoyao","Tinoc"]
    },
    "ILOCOS NORTE": {
        label: "Ilocos Norte",
        fee: "₱70",
        cities: ["Adams","Bacarra","Badoc","Bangui","Banna","Batac City","Burgos","Carasi","Currimao","Dingras","Dumalneg","Laoag City","Marcos","Nueva Era","Pagudpud","Paoay","Pasuquin","Piddig","Pinili","San Nicolas","Sarrat","Solsona","Vintar"]
    },
    "ILOCOS SUR": {
        label: "Ilocos Sur",
        fee: "₱70",
        cities: ["Alilem","Banayoyo","Bantay","Burgos","Cabugao","Candon City","Caoayan","Cervantes","Galimuyod","Gregorio del Pilar","Lidlidda","Magsingal","Nagbukel","Narvacan","Quirino","Salcedo","San Emilio","San Esteban","San Ildefonso","San Juan","San Vicente","Santa","Santa Catalina","Santa Cruz","Santa Lucia","Santa Maria","Santiago","Santo Domingo","Sigay","Sinait","Sugpon","Suyo","Tagudin","Vigan City"]
    },
    "ILOILO": {
        label: "Iloilo",
        fee: "₱90",
        cities: ["Ajuy","Alimodian","Anilao","Badiangan","Balasan","Banate","Barotac Nuevo","Barotac Viejo","Batad","Bingawan","Cabatuan","Calinog","Carles","Concepcion","Dingle","Dueñas","Dumangas","Estancia","Guimbal","Igbaras","Iloilo City","Janiuay","Lambunao","Leganes","Lemery","Leon","Maasin","Miagao","Mina","New Lucena","Oton","Passi City","Pavia","Pototan","San Dionisio","San Enrique","San Joaquin","San Miguel","San Rafael","Santa Barbara","Sara","Tigbauan","Tubungan","Zarraga"]
    },
    "ISABELA": {
        label: "Isabela",
        fee: "₱70",
        cities: ["Alicia","Angadanan","Aurora","Benito Soliven","Burgos","Cabagan","Cabatuan","Cauayan City","Cordon","Delfin Albano","Dinapigue","Divilacan","Echague","Gamu","Ilagan City","Jones","Luna","Maconacon","Mallig","Naguilian","Palanan","Quezon","Quirino","Ramon","Reina Mercedes","Roxas","San Agustin","San Guillermo","San Isidro","San Manuel","San Mariano","San Mateo","San Pablo","Santa Maria","Santiago City","Santo Tomas","Tumauini"]
    },
    "KALINGA": {
        label: "Kalinga",
        fee: "₱70",
        cities: ["Balbalan","Lubuagan","Pasil","Pinukpuk","Rizal","Tabuk City","Tanudan","Tinglayan"]
    },
    "LA UNION": {
        label: "La Union",
        fee: "₱80",
        cities: ["Agoo","Aringay","Bacnotan","Bagulin","Balaoan","Bangar","Bauang","Burgos","Caba","Luna","Naguilian","Pugo","Rosario","San Fernando City","San Gabriel","San Juan","Santo Tomas","Santol","Sizap","Sudipen","Tubao"]
    },
    "LAGUNA": {
        label: "Laguna",
        fee: "₱70",
        cities: ["Alaminos","Bay","Biñan City","Cabuyao City","Calamba City","Cavinti","Famy","Kalayaan","Liliw","Los Baños","Luisiana","Lumban","Mabitac","Magdalena","Majayjay","Marikina City","Nagcarlan","Paete","Pagsanjan","Pakil","Pangil","Pila","Rizal","San Pablo City","San Pedro City","Santa Cruz","Santa Maria","Santa Rosa City","Siniloan","Victoria"]
    },
    "LANAO DEL NORTE": {
        label: "Lanao del Norte",
        fee: "₱95",
        cities: ["Bacolod","Balindong","Baroy","Iligan City","Kapatagan","Kauswagan","Kolambugan","Lala","Linamon","Magsaysay","Maigo","Munai","Nunungan","Pantao Ragat","Pantar","Poona Piagapo","Salvador","Sapad","Sultan Naga Dimaporo","Tagoloan","Tangcal","Tubod"]
    },
    "LANAO DEL SUR": {
        label: "Lanao del Sur",
        fee: "₱95",
        cities: ["Bacolod-Kalawi","Balabagan","Balindong","Bayang","Binidayan","Bubong","Butig","Calilangan","Ditsaan-Ramain","Ganassi","Kapai","Kapatagan","Lumba-Bayabao","Lumbaca-Unayan","Lumbatan","Lumbayanague","Madalum","Madamba","Maguing","Malabang","Marantao","Marawi City","Marogong","Masiu","Mulondo","Pagayawan","Piagapo","Poona Bayabao","Pualas","Saguiaran","Sultan Dumalondong","Tagoloan II","Tamparan","Taraka","Tubaran","Tugaya","Wao"]
    },
    "LEYTE": {
        label: "Leyte",
        fee: "₱90",
        cities: ["Abuyog","Alangalang","Albuera","Babatngon","Barugo","Bato","Baybay City","Burauen","Calubian","Capoocan","Carigara","Dagami","Dulag","Hilongos","Hindang","Inopacan","Isabel","Jaro","Javier","Julita","Kananga","La Paz","Leyte","Liloan","Macarthur","Mahaplag","Matag-ob","Matalom","Mayorga","Merida","Ormoc City","Palo","Palompon","Pastrana","San Isidro","San Miguel","Santa Fe","Tabango","Tabontabon","Tacloban City","Tanauan","Tolosa","Tunga","Villaba"]
    },
    "NORTHERN SAMAR": {
        label: "Northern Samar",
        fee: "₱90–₱110",
        cities: ["Allen","Biri","Bobon","Capul","Catarman","Catubig","Gamay","Laoang","Lapinig","Las Navas","Lavezares","Lope de Vega","Mapanas","Mondragon","Palapag","Pambujan","Rosario","San Antonio","San Isidro","San Jose","San Roque","San Vicente","Silvino Lubos","Victoria"]
    },
    "MAGUINDANAO": {
        label: "Maguindanao",
        fee: "₱95",
        cities: ["Ampatuan","Barira","Buldon","Buluan","Cotabato City","Datu Abdullah Sangki","Datu Anggal Midtimbang","Datu Blah T. Sinsuat","Datu Hoffer Ampatuan","Datu Montawal","Datu Odin Sinsuat","Datu Paglas","Datu Piang","Datu Salibo","Datu Saudi-Ampatuan","Datu Unsay","General Salipada K. Pendatun","Guindulungan","Kabuntalan","Mamasapano","Mangudadatu","Matanog","Northern Kabuntalan","Pagagawan","Pagalungan","Paglat","Pandag","Parang","Rajah Buayan","Shariff Aguak","Shariff Saydona Mustapha","South Upi","Sultan Kudarat","Sultan Mastura","Sultan sa Barongis","Talayan","Talitay","Upi"]
    },
    "MARINDUQUE": {
        label: "Marinduque",
        fee: "₱70",
        cities: ["Boac","Buenavista","Gasan","Mogpog","Santa Cruz","Torrijos"]
    },
    "MASBATE": {
        label: "Masbate",
        fee: "₱70–₱110",
        cities: ["Aroroy","Baleno","Balud","Batuan","Cataingan","Cawayan","Claveria","Dimasalang","Esperanza","Mandaon","Masbate City","Milagros","Mobo","Monreal","Palanas","Pio V. Corpuz","Placer","San Fernando","San Jacinto","San Pascual","Uson"]
    },
    "METRO MANILA": {
        label: "Metro Manila (NCR)",
        fee: "₱70",
        cities: ["Caloocan City","Las Piñas City","Makati City","Malabon City","Mandaluyong City","Manila City","Marikina City","Muntinlupa City","Navotas City","Parañaque City","Pasay City","Pasig City","Pateros","Quezon City","San Juan City","Taguig City","Valenzuela City"]
    },
    "MISAMIS OCCIDENTAL": {
        label: "Misamis Occidental",
        fee: "₱95",
        cities: ["Aloran","Baliangao","Bonifacio","Calamba","Clarin","Concepcion","Don Victoriano Chiongbian","Jimenez","Lopez Jaena","Oroquieta City","Ozamiz City","Panaon","Plaridel","Sapang Dalaga","Sinacaban","Tangub City","Tudela"]
    },
    "MISAMIS ORIENTAL": {
        label: "Misamis Oriental",
        fee: "₱95",
        cities: ["Alubijid","Balingasag","Balingoan","Binuangan","Cagayan de Oro City","Claveria","El Salvador City","Gingoog City","Gitagum","Initao","Jasaan","Kinoguitan","Lagonglong","Laguindingan","Libertad","Lugait","Magsaysay","Manticao","Medina","Naawan","Opol","Salay","Sugbongcogon","Tagoloan","Talisayan","Villanueva"]
    },
    "MOUNTAIN PROVINCE": {
        label: "Mountain Province",
        fee: "₱110",
        cities: ["Barlig","Bauko","Besao","Bontoc","Natonin","Paracelis","Sabangan","Sadanga","Sagada","Tadian"]
    },
    "NEGROS OCCIDENTAL": {
        label: "Negros Occidental",
        fee: "₱90",
        cities: ["Bacolod City","Binalbagan","Calatrava","Candoni","Cauayan","Enrique B. Magalona","Escalante City","Himamaylan City","Hinigaran","Hinoba-an","Ilog","Isabela","Kabankalan City","La Carlota City","La Castellana","Manapla","Moises Padilla","Murcia","Pontevedra","Pulupandan","Sagay City","Salvador Benedicto","San Carlos City","San Enrique","Silay City","Sipalay City","Toboso","Toboso","Valladolid","Victorias City"]
    },
    "NEGROS ORIENTAL": {
        label: "Negros Oriental",
        fee: "₱90",
        cities: ["Amlan","Ayungon","Bacong","Bais City","Basay","Bayawan City","Bindoy","Canlaon City","Dauin","Dumaguete City","Guihulngan City","Jimalalud","La Libertad","Mabinay","Manjuyod","Pamplona","San Jose","Santa Catalina","Siaton","Sibulan","Tanjay City","Tayasan","Trinidad","Vallehermoso","Zamboanguita"]
    },
    "NUEVA ECIJA": {
        label: "Nueva Ecija",
        fee: "₱70",
        cities: ["Aliaga","Bongabon","Cabanatuan City","Cabiao","Carranglan","Cuyapo","Gabaldon","Gapan City","General Mamerto Natividad","General Tinio","Guimba","Jaen","Laur","Licab","Llanera","Lupao","Muñoz City","Nampicuan","Palayan City","Pantabangan","Peñaranda","Quezon","Rizal","San Antonio","San Isidro","San Jose City","San Leonardo","Santa Rosa","Santo Domingo","Talavera","Talugtug","Zaragoza"]
    },
    "NUEVA VIZCAYA": {
        label: "Nueva Vizcaya",
        fee: "₱70",
        cities: ["Alfonso Castañeda","Ambaguio","Aritao","Bagabag","Bambang","Bayombong","Diadi","Dupax del Norte","Dupax del Sur","Kasibu","Kayapa","Quezon","Santa Fe","Solano","Villaverde"]
    },
    "OCCIDENTAL MINDORO": {
        label: "Occidental Mindoro",
        fee: "₱70",
        cities: ["Abra de Ilog","Calintaan","Looc","Lubang","Magsaysay","Mamburao","Paluan","Rizal","Sablayan","San Jose","Santa Cruz"]
    },
    "ORIENTAL MINDORO": {
        label: "Oriental Mindoro",
        fee: "₱70",
        cities: ["Baco","Bansud","Bongabong","Bulalacao","Calapan City","Gloria","Gloria","Mansalay","Naujan","Pinamalayan","Pola","Puerto Galera","Roxas","San Teodoro","Socorro","Victoria"]
    },
    "PALAWAN": {
        label: "Palawan",
        fee: "₱90",
        cities: ["Aborlan","Agutaya","Araceli","Balabac","Bataraza","Brooke's Point","Busuanga","Cagayancillo","Coron","Culion","Cuyo","Dumaran","El Nido","Española","Kalayaan","Linapacan","Magsaysay","Narra","Puerto Princesa City","Quezon","Rizal","Roxas","San Vicente","Sofronio Española","Taytay","Turtle Islands"]
    },
    "PAMPANGA": {
        label: "Pampanga",
        fee: "₱70",
        cities: ["Angeles City","Apalit","Arayat","Bacolor","Candaba","Floridablanca","Guagua","Lubao","Mabalacat City","Macabebe","Magalang","Masantol","Mexico","Minalin","Porac","San Fernando City","San Luis","San Simon","Santa Ana","Santa Rita","Santo Tomas","Sasmuan"]
    },
    "PANGASINAN": {
        label: "Pangasinan",
        fee: "₱70",
        cities: ["Agno","Aguilar","Alaminos City","Alcala","Anda","Asingan","Balungao","Bani","Basista","Bautista","Bayambang","Binalonan","Binmaley","Bugallon","Burgos","Calasiao","Dagupan City","Dasol","Infanta","Labrador","Laoac","Lingayen","Mabini","Malasiqui","Manaoag","Mangaldan","Mangatarem","Mapandan","Natividad","Pozzorubio","Rosales","San Carlos City","San Fabian","San Jacinto","San Manuel","San Nicolas","San Quintin","Santa Barbara","Santa Maria","Santiago","Sison","Sual","Tayug","Umingan","Urbiztondo","Urdaneta City","Villasis"]
    },
    "QUEZON": {
        label: "Quezon",
        fee: "₱70",
        cities: ["Agdangan","Alabat","Atimonan","Buenavista","Burdeos","Calauag","Candelaria","Catanauan","Dolores","General Luna","General Nakar","Guinayangan","Gumaca","Infanta","Jomalig","Lopez","Lucban","Lucena City","Macalelon","Mauban","Mulanay","Padre Burgos","Pagbilao","Panukulan","Patnanungan","Perez","Pitogo","Plaridel","Polillo","Quezon","Real","Sampaloc","San Andres","San Antonio","San Francisco","San Narciso","Sariaya","Tagkawayan","Tayabas City","Tiaong","Unisan"]
    },
    "QUIRINO": {
        label: "Quirino",
        fee: "₱70",
        cities: ["Aglipay","Cabarroguis","Diffun","Maddela","Nagtipunan","Saguday"]
    },
    "RIZAL": {
        label: "Rizal",
        fee: "₱70",
        cities: ["Angono","Antipolo City","Baras","Binangonan","Cainta","Cardona","Jala-Jala","Morong","Pililla","Rodriguez","San Mateo","Tanay","Taytay","Teresa"]
    },
    "ROMBLON": {
        label: "Romblon",
        fee: "₱110",
        cities: ["Alcantara","Banton","Cajidiocan","Calatrava","Concepcion","Corcuera","Ferrol","Looc","Magdiwang","Odiongan","Romblon","San Agustin","San Andres","San Fernando","San Jose","Santa Fe","Santa Maria"]
    },
    "SARANGANI": {
        label: "Sarangani",
        fee: "₱95",
        cities: ["Alabel","Glan","Kiamba","Maitum","Malapatan","Malungon","Maasim"]
    },
    "SIQUIJOR": {
        label: "Siquijor",
        fee: "₱110",
        cities: ["Enrique Villanueva","Larena","Lazi","Maria","San Juan","Siquijor"]
    },
    "SORSOGON": {
        label: "Sorsogon",
        fee: "₱70",
        cities: ["Barcelona","Bulan","Bulusan","Casiguran","Castilla","Donsol","Gubat","Irosin","Juban","Magallanes","Matnog","Pilar","Prieto Diaz","Santa Magdalena","Sorsogon City"]
    },
    "SOUTH COTABATO": {
        label: "South Cotabato",
        fee: "₱95",
        cities: ["Banga","General Santos City","Koronadal City","Lake Sebu","Norala","Polomolok","Santo Niño","Surallah","T'boli","Tampakan","Tantangan","Tupi"]
    },
    "SOUTHERN LEYTE": {
        label: "Southern Leyte",
        fee: "₱90–₱110",
        cities: ["Anahawan","Bontoc","Hinunangan","Hinundayan","Libagon","Liloan","Limasawa","Maasin City","Macrohon","Malitbog","Padre Burgos","Pintuyan","Saint Bernard","San Francisco","San Juan","San Ricardo","Silago","Sogod","Tomas Oppus"]
    },
    "SULTAN KUDARAT": {
        label: "Sultan Kudarat",
        fee: "₱95",
        cities: ["Bagumbayan","Columbio","Esperanza","Isulan","Kalamansig","Lebak","Lutayan","Lambayong","Palimbang","President Quirino","Senator Ninoy Aquino","Tacurong City"]
    },
    "SULU": {
        label: "Sulu",
        fee: "₱110",
        cities: ["Hadji Panglima Tahil","Indanan","Jolo","Kalingalan Caluang","Lugus","Luuk","Maimbung","Old Panamao","Omar","Panamao","Pangutaran","Parang","Pata","Patikul","Siasi","Talipao","Tapul","Tongkil"]
    },
    "SURIGAO DEL NORTE": {
        label: "Surigao del Norte",
        fee: "₱95–₱110",
        cities: ["Alegria","Bacuag","Burgos","Claver","Dapa","Del Carmen","General Luna","Gigaquit","Mainit","Malimono","Pilar","Placer","San Benito","San Francisco","San Isidro","Santa Monica","Sison","Socorro","Surigao City","Tagana-an","Tubod"]
    },
    "SURIGAO DEL SUR": {
        label: "Surigao del Sur",
        fee: "₱95",
        cities: ["Barobo","Bayabas","Bislig City","Cagwait","Cantilan","Carmen","Carrascal","Cortes","Hinatuan","Lanuza","Lianga","Lingig","Madrid","Marihatag","San Agustin","San Miguel","Tagbina","Tago","Tandag City"]
    },
    "TARLAC": {
        label: "Tarlac",
        fee: "₱70",
        cities: ["Anao","Bamban","Camiling","Capas","Concepcion","Gerona","La Paz","Mayantoc","Moncada","Paniqui","Pura","Ramos","San Clemente","San Jose","San Manuel","Santa Ignacia","Tarlac City","Victoria"]
    },
    "TAWI-TAWI": {
        label: "Tawi-Tawi",
        fee: "₱110",
        cities: ["Bongao","Languyan","Mapun","Panglima Sugala","Sapa-Sapa","Sibutu","Simunul","Sitangkai","South Ubian","Tandubas","Turtle Islands"]
    },
    "WESTERN SAMAR": {
        label: "Western Samar",
        fee: "₱90",
        cities: ["Almagro","Basey","Calbayog City","Calbiga","Catbalogan City","Daram","Gandara","Hinabangan","Jiabong","Marabut","Matuguinao","Motiong","Pagsanghan","Paranas","Pinabacdao","San Jorge","San Jose de Buan","San Sebastian","Santa Rita","Santo Niño","Tarangnan","Villareal","Zumarraga"]
    },
    "ZAMBALES": {
        label: "Zambales",
        fee: "₱70",
        cities: ["Botolan","Cabangan","Candelaria","Castillejos","Iba","Masinloc","Olongapo City","Palauig","San Antonio","San Felipe","San Marcelino","San Narciso","Santa Cruz","Subic"]
    },
    "ZAMBOANGA DEL NORTE": {
        label: "Zamboanga del Norte",
        fee: "₱95",
        cities: ["Baliguian","Dapitan City","Dipolog City","Godod","Gutalac","Jose Dalman","Kalawit","Katipunan","La Libertad","Labason","Leon B. Postigo","Liloy","Manukan","Mutia","Piñan","Polanco","President Manuel A. Roxas","Rizal","Roxas","Salug","San Jose","Sergio Osmeña Sr.","Siayan","Sibuco","Sibutad","Sindangan","Siocon","Sirawai","Tampilisan"]
    },
    "ZAMBOANGA DEL SUR": {
        label: "Zamboanga del Sur",
        fee: "₱95",
        cities: ["Aurora","Bayog","Dimataling","Dinas","Dumalinao","Dumingag","Guipos","Josefina","Kumalarang","Labangan","Lapuyan","Mahayag","Margosatubig","Midsalip","Molave","Pagadian City","Pitogo","Ramon Magsaysay","San Miguel","San Pablo","Sominot","Tabina","Tambulig","Tigbao","Tukuran","Vincenzo A. Sagun","Zamboanga City"]
    },
    "ZAMBOANGA SIBUGAY": {
        label: "Zamboanga Sibugay",
        fee: "₱95",
        cities: ["Alicia","Buug","Diplahan","Imelda","Ipil","Kabasalan","Mabuhay","Malangas","Naga","Olutanga","Payao","Roseller Lim","Siay","Talusan","Titay","Tungawan"]
    }
};
