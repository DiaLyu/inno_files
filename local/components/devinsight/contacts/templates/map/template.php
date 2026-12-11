<?php

$map = json_encode($arResult["YANDEX_MAP"]);
?>

<style>
    #map {
        width: 100%;
        height: 600px;
        padding: 0;
        margin: 0;
    }
</style>
<script>
    // Функция ymaps.ready() будет вызвана, когда
    // загрузятся все компоненты API, а также когда будет готово DOM-дерево.
    function init_map() {
        ymaps.ready(function () {

            let full_array = <?php echo $map; ?>;

            let districtByIso = {};
            for (var distrib in full_array) {
                for (var region in full_array[distrib].REGION_CODE) {
                    districtByIso[full_array[distrib].REGION_CODE[region]] = distrib;
                }
            }

            var map = new ymaps.Map('map', {
                center: [58, 53],
                zoom: 4,
                type: null,
                controls: ['zoomControl']
            },{
                restrictMapArea: [[10, 10], [85,-160]]
            });
            map.controls.get('zoomControl').options.set({size: 'small'});

            // Добавим заливку цветом.
            var pane = new ymaps.pane.StaticPane(map, {
                zIndex: 100, css: {
                    width: '100%', height: '100%', backgroundColor: '#f7f7f7'
                }
            });
            map.panes.append('white', pane);

            // Зададим цвета федеральных округов.
            let districtColors = {};
            for (var id in full_array) {
                districtColors[id] = full_array[id].COLOR_ON_MAP;
            }
            districtColors['default'] = '#dddddd';

            // Зададим подсказки при наведении на федеральный округ.
            let districtsHints = {};
            for (var id in full_array) {
                districtsHints[id] = full_array[id].NAME;
            }
            districtsHints['default'] = '';
            // Создадим детальную информацию.
            let districtsDetail = {};
            for (var id in full_array) {
                districtsDetail[id] = full_array[id].DESCRIPTION;
            }
            districtsDetail['default'] = '';

            // Создадим балун.
            var districtBalloon = new ymaps.Balloon(map);
            districtBalloon.options.setParent(map.options);
            // Загрузим регионы.
            ymaps.borders.load('RU', {
                lang: 'ru',
                quality: 2
            }).then(function (result) {
                // Создадим объект, в котором будут храниться коллекции с нашими регионами.
                var districtCollections = {};
                // Для каждого федерального округа создадим коллекцию.
                for (var district in districtColors) {
                    districtCollections[district] = new ymaps.GeoObjectCollection(null, {
                        fillColor: districtColors[district],
                        strokeColor: districtColors[district],
                        strokeOpacity: 0.3,
                        fillOpacity: 0.3,
                        hintCloseTimeout: 0,
                        hintOpenTimeout: 0
                    });
                    // Создадим свойство в коллекции, которое позже наполним названиями субъектов РФ.
                    districtCollections[district].properties.districts = [];
                }

                result.features.forEach(function (feature) {

                    var iso = feature.properties.iso3166;
                    var name = feature.properties.name;
                    var district = districtByIso[iso];

                    if(typeof(district) == "undefined" || district === null) {
                        district = 'default';
                    }

                    // Для каждого субъекта РФ зададим подсказку с названием федерального округа, которому он принадлежит.

                    feature.properties.hintContent = districtsHints[district];
                    feature.properties.description = districtsDetail[district];
                    if(district != 'default') {
                    }
                    // Добавим имя субъекта РФ в массив.
                    districtCollections[district].properties.districts.push(name);
                    // Добавим субъект РФ в соответствующую коллекцию.
                    districtCollections[district].add(new ymaps.GeoObject(feature));


                });
                // Создадим переменную, в которую будем сохранять выделенный в данный момент федеральный округ.
                var highlightedDistrict;
                for (var districtName in districtCollections) {

                    // Добавим коллекцию на карту.
                    map.geoObjects.add(districtCollections[districtName]);
                    // При наведении курсора мыши будем выделять федеральный округ.
                    districtCollections[districtName].events.add('mouseenter', function (event) {
                        var district = event.get('target').getParent();
                        //костыль (#dddddd - это дефолтные части карты (части на каоторых нет дистрибьютеров))
                        if(district.options['_options'].fillColor != '#dddddd') {
                            district.options.set({fillOpacity: 1});
                        }
                    });
                    // При выводе курсора за пределы объекта вернем опции по умолчанию.
                    districtCollections[districtName].events.add('mouseleave', function (event) {
                        var district = event.get('target').getParent();
                        if (district !== highlightedDistrict) {
                            district.options.set({fillOpacity: 0.3});
                        }
                    });
                    // Подпишемся на событие клика.
                    districtCollections[districtName].events.add('click', function (event) {
                        var target = event.get('target');
                        var district = target.getParent();
                        console.log('target');
                        console.log(target);
                        console.log('district');
                        console.log(district);
                        // Если на карте выделен федеральный округ, то мы снимаем с него выделение.
                        if (highlightedDistrict) {
                            highlightedDistrict.options.set({fillOpacity: 0.3})
                        }
                        // Откроем балун в точке клика. В балуне будут перечислены регионы того федерального округа,
                        // по которому кликнул пользователь.
                        //костыль (#dddddd - это дефолтные части карты (части на каоторых нет дистрибьютеров))
                        if(district.options['_options'].fillColor != '#dddddd') {
                            districtBalloon.open(event.get('coords'),
                                target.properties._data.description
                                //district.properties.districts.join('<br>')
                            );
                            // Выделим федеральный округ.
                            district.options.set({fillOpacity: 1});
                            // Сохраним ссылку на выделенный федеральный округ.
                            highlightedDistrict = district;
                        }
                    });
                }
            })
        });
    }
</script>

<div id="map"></div>
