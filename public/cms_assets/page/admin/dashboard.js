$.fn.andSelf = function () {
    return this.addBack.apply(this, arguments);
};

var map;
var heatmap;
var gmarkers = [];
var mapOptions = {
    zoom: 17,
    center: new google.maps.LatLng(-6.364255, 106.84117),
    mapTypeId: google.maps.MapTypeId.ROADMAP,
    // disableDefaultUI: false,
    // streetViewControl: false,
    // gestureHandling: "cooperative",
    // mapTypeControl: false,
    // overviewMapControl: false,
};
var MapStyles = [
    {
        featureType: "administrative.country",
        elementType: "labels.text",
        stylers: [
            {
                lightness: "29",
            },
        ],
    },
    {
        featureType: "administrative.province",
        elementType: "labels.text.fill",
        stylers: [
            {
                lightness: "-12",
            },
            {
                color: "#796340",
            },
        ],
    },
    {
        featureType: "administrative.locality",
        elementType: "labels.text.fill",
        stylers: [
            {
                lightness: "15",
            },
            {
                saturation: "15",
            },
        ],
    },
    // {
    //     "featureType": "landscape.man_made",
    //     "elementType": "geometry",
    //     "stylers": [
    //         {
    //             "visibility": "on"
    //         },
    //         {
    //             "color": "#fbf5ed"
    //         }
    //     ]
    // },
    {
        featureType: "landscape.natural",
        elementType: "geometry",
        stylers: [
            {
                visibility: "on",
            },
            {
                color: "#fbf5ed",
            },
        ],
    },
    {
        featureType: "poi",
        elementType: "labels",
        stylers: [
            {
                visibility: "off",
            },
        ],
    },
    {
        featureType: "poi.attraction",
        elementType: "all",
        stylers: [
            {
                visibility: "on",
            },
            {
                lightness: "30",
            },
            {
                saturation: "-41",
            },
            {
                gamma: "0.84",
            },
        ],
    },
    {
        featureType: "poi.attraction",
        elementType: "labels",
        stylers: [
            {
                visibility: "on",
            },
        ],
    },
    {
        featureType: "poi.business",
        elementType: "all",
        stylers: [
            {
                visibility: "off",
            },
        ],
    },
    {
        featureType: "poi.business",
        elementType: "labels",
        stylers: [
            {
                visibility: "off",
            },
        ],
    },
    {
        featureType: "poi.medical",
        elementType: "geometry",
        stylers: [
            {
                color: "#fbd3da",
            },
        ],
    },
    {
        featureType: "poi.medical",
        elementType: "labels",
        stylers: [
            {
                visibility: "on",
            },
        ],
    },
    {
        featureType: "poi.park",
        elementType: "geometry",
        stylers: [
            {
                color: "#b0e9ac",
            },
            {
                visibility: "on",
            },
        ],
    },
    {
        featureType: "poi.park",
        elementType: "labels",
        stylers: [
            {
                visibility: "on",
            },
        ],
    },
    {
        featureType: "poi.park",
        elementType: "labels.text.fill",
        stylers: [
            {
                hue: "#68ff00",
            },
            {
                lightness: "-24",
            },
            {
                gamma: "1.59",
            },
        ],
    },
    {
        featureType: "poi.sports_complex",
        elementType: "all",
        stylers: [
            {
                visibility: "on",
            },
        ],
    },
    {
        featureType: "poi.sports_complex",
        elementType: "geometry",
        stylers: [
            {
                saturation: "10",
            },
            {
                color: "#c3eb9a",
            },
        ],
    },
    {
        featureType: "road",
        elementType: "geometry.stroke",
        stylers: [
            {
                visibility: "on",
            },
            {
                lightness: "30",
            },
            {
                color: "#e7ded6",
            },
        ],
    },
    {
        featureType: "road",
        elementType: "labels",
        stylers: [
            {
                visibility: "on",
            },
            {
                saturation: "-39",
            },
            {
                lightness: "28",
            },
            {
                gamma: "0.86",
            },
        ],
    },
    {
        featureType: "road.highway",
        elementType: "geometry.fill",
        stylers: [
            {
                color: "#ffe523",
            },
            {
                visibility: "on",
            },
        ],
    },
    {
        featureType: "road.highway",
        elementType: "geometry.stroke",
        stylers: [
            {
                visibility: "on",
            },
            {
                saturation: "0",
            },
            {
                gamma: "1.44",
            },
            {
                color: "#fbc28b",
            },
        ],
    },
    {
        featureType: "road.highway",
        elementType: "labels",
        stylers: [
            {
                visibility: "on",
            },
            {
                saturation: "-40",
            },
        ],
    },
    {
        featureType: "road.arterial",
        elementType: "geometry",
        stylers: [
            {
                color: "#fed7a5",
            },
        ],
    },
    {
        featureType: "road.arterial",
        elementType: "geometry.fill",
        stylers: [
            {
                visibility: "on",
            },
            {
                gamma: "1.54",
            },
            {
                color: "#fbe38b",
            },
        ],
    },
    {
        featureType: "road.local",
        elementType: "geometry.fill",
        stylers: [
            {
                color: "#ffffff",
            },
            {
                visibility: "on",
            },
            {
                gamma: "2.62",
            },
            {
                lightness: "10",
            },
        ],
    },
    {
        featureType: "road.local",
        elementType: "geometry.stroke",
        stylers: [
            {
                visibility: "on",
            },
            {
                weight: "0.50",
            },
            {
                gamma: "1.04",
            },
        ],
    },
    {
        featureType: "transit.station.airport",
        elementType: "geometry.fill",
        stylers: [
            {
                color: "#dee3fb",
            },
        ],
    },
    {
        featureType: "water",
        elementType: "geometry",
        stylers: [
            {
                saturation: "46",
            },
            {
                color: "#a4e1ff",
            },
        ],
    },
];

function initMap() {
    map = new google.maps.Map(
        document.getElementById("google-map-default"),
        mapOptions
    );
    map.setOptions({
        styles: MapStyles,
    });

    heatmap = new google.maps.visualization.HeatmapLayer({
        data: [],
        map: map,
    });
}
$(window).resize(function () {
    google.maps.event.trigger(map, "resize");
});

$(document).ready(function () {
    initMap();
    usia_chart();
    agama_chart();
    penduduk_chart();
    getApiSite("pinmap");

    $(".vcarousel").carousel({
        interval: 3000,
    });

    $("#owl-demo2").owlCarousel({
        margin: 20,
        nav: true,
        dots: true,
        autoplay: true,
        loop: $(".owl-carousel .item").length > 1 ? true : false,
        responsive: {
            0: {
                items: 1,
            },
            480: {
                items: 2,
            },
            700: {
                items: 4,
            },
            1000: {
                items: 3,
            },
            1100: {
                items: 5,
            },
        },
    });
});

$("body").delegate(".gis_filter", "change", function (e) {
    if (heatmap.getMap()) {
        heatmap.setMap(null);
        getApiSite("heatmap");
    } else {
        heatmap.setMap(null);
        getApiSite("pinmap");
    }
});

// function initMap() {
// 	map = new google.maps.Map(document.getElementById('gmaps-simple'), {
// 		zoom: 17,
// 		center: {
// 			lat: -6.364255,
// 			lng: 106.841170
// 		},
// 		mapTypeControl: false,
// 		streetViewControl: false
// 	});

// 	// Create new marker on double click event on the map
// 	google.maps.event.addListener(map, 'dblclick', function (event) {
// 		var marker = new google.maps.Marker({
// 			position: event.latLng,
// 			map: map,
// 			title: event.latLng.lat() + ', ' + event.latLng.lng()
// 		});

// 		// Update lat/long value of div when the marker is clicked
// 		marker.addListener('click', function () {
// 			// document.getElementById('latclicked').innerHTML = event.latLng.lat();
// 			// document.getElementById('longclicked').innerHTML =  event.latLng.lng();
// 			console.log(event.latLng.lng(), event.latLng.lat());
// 		});
// 	});
// }

function toggleHeatmap() {
    if (heatmap.getMap()) {
        heatmap.setMap(null);
        getApiSite("pinmap");
    } else {
        getApiSite("heatmap");
        removeMarkers();
    }
}

function changeRadius() {
    heatmap.set("radius", heatmap.get("radius") ? null : 20);
}

// function getApiSiteHeatmap() {
//     var link = "get_penduduk";
//     var is_muslim = $("#is_muslim:checked").val();
//     var is_jamaah = $("#is_jamaah:checked").val();
//     var is_remaja_masjid = $("#is_remaja_masjid:checked").val();
//     var donatur_class_a = $("#donatur_class_a:checked").val();
//     var donatur_class_b = $("#donatur_class_b:checked").val();
//     var donatur_class_c = $("#donatur_class_c:checked").val();
//     $.ajax({
//         url: "Api/" + link,
//         dataType: "json",
//         type: "POST",
//         data: {
//             kunci: "YXBpa2V5bWFzamlkZ3RhLmlk",
//             is_muslim: is_muslim,
//             is_jamaah: is_jamaah,
//             is_remaja_masjid,
//             is_remaja_masjid,
//             donatur_class_a: donatur_class_a,
//             donatur_class_b: donatur_class_b,
//             donatur_class_c: donatur_class_c,
//         },
//         success: function (result) {
//             removeMarkers();
//             if (result.status == "ok") {
//                 var array_longlat = [];
//                 $.each(result.data, function (i, val) {
//                     if (
//                         (is_muslim == 1 && val.is_muslim >= 1) ||
//                         (is_jamaah == 1 && val.is_jamaah >= 1) ||
//                         (is_remaja_masjid == 1 && val.is_remaja_masjid >= 1) ||
//                         (donatur_class_a == 1 && val.donatur_class_a >= 1) ||
//                         (donatur_class_b == 1 && val.donatur_class_b >= 1) ||
//                         (donatur_class_c == 1 && val.donatur_class_c >= 1)
//                     ) {
//                         array_longlat[i] = new google.maps.LatLng(
//                             val.latitude,
//                             val.longitude
//                         );
//                     }
//                 });
//                 heatmap = new google.maps.visualization.HeatmapLayer({
//                     data: array_longlat,
//                     map: map,
//                 });
//             }
//         },
//     });
// }

function getApiSite(type) {
    var link = "get_penduduk";
    var checked_item = $(".gis_filter:checked");
    var checked_item_remap = [];
    $(checked_item).each(function (i, val) {
        checked_item_remap[i] = val.id;
    });
    $.ajax({
        url: "Api/" + link,
        dataType: "json",
        type: "POST",
        data: {
            kunci: "YXBpa2V5bWFzamlkZ3RhLmlk",
            gis_filter: checked_item_remap,
        },
        success: function (result) {
            removeMarkers();
            if (result.status == "ok") {
                var array_longlat = [];
                $.each(result.data, function (i, val) {
                    val.icon_status = "marker-green.svg";
                    if (val.flag == 0) {
                        val.icon_status = "marker-red.svg";
                    } else {
                        array_longlat[i] = new google.maps.LatLng(
                            parseFloat(val.latitude),
                            parseFloat(val.longitude)
                        );
                    }
                    if (type == "pinmap") {
                        addMark(val);
                    }
                });
                heatmap = new google.maps.visualization.HeatmapLayer({
                    data: array_longlat,
                    map: map,
                });
                // if (type != "heatmap") {
                // heatmap.setMap(null);
                // }
            }
        },
    });
}

function addMark(val) {
    icon_scale = new google.maps.Size(15, 20);
    var icon = {
        url: "cms_assets/img/map-marker/" + val.icon_status,
        size: icon_scale,
        scaledSize: icon_scale,
    };
    var marker = new google.maps.Marker({
        SetMap: this,
        position: new google.maps.LatLng(
            parseFloat(val.latitude),
            parseFloat(val.longitude)
        ),
        icon: icon,
    });
    marker.setMap(map);
    gmarkers.push(marker);
    var infoWindow = new google.maps.InfoWindow();
    var infowincontent =
        '<h3 style="margin-top:5px"><img style="height:20px;" src="cms_assets/img/map-marker/' +
        val.icon_status +
        '">&nbsp&nbsp' +
        val.alamat +
        "</h3><div>" +
        "<p>" +
        '<b><span class="btn btn-default btn-sm"> Muslim:' +
        val.is_muslim +
        ' </span><span class="btn btn-default btn-sm">Jama\'ah:' +
        val.is_jamaah +
        ' </span><span class="btn btn-default btn-sm"> Remaja Masjid:' +
        val.is_remaja_masjid +
        "</span></b></p>" +
        '<a class="btn btn-info btn-sm" href="penduduk/detail/' +
        val.id +
        '">Show Detail</a>' +
        "</div>";
    marker.addListener("click", function () {
        infoWindow.setContent(infowincontent);
        infoWindow.open(this, marker);
    });
}

function removeMarkers() {
    var jml = gmarkers.length;
    for (i = 0; i < jml; i++) {
        gmarkers[i].setMap(null);
    }
    gmarkers = [];
}

function pekerja_internal_chart() {
    var link = "get_pekerja_internal_data_chart";
    $.ajax({
        url: "Api/" + link,
        dataType: "json",
        type: "POST",
        data: {
            kunci: "YXBpa2V5bWFzamlkZ3RhLmlk",
        },
        success: function (result) {
            if (result.status == "ok") {
                var data_chart = result.data.chart;
                var data_value = $.map(data_chart, function (x, i) {
                    return [x.value];
                });
                var data_label = $.map(data_chart, function (x, i) {
                    return [x.label];
                });
                var data_backgroundcolor = $.map(data_chart, function (x, i) {
                    return [newColor()];
                });
                var config = {
                    type: "pie",
                    data: {
                        datasets: [
                            {
                                data: data_value,
                                backgroundColor: data_backgroundcolor,
                                borderWidth: 0,
                            },
                        ],
                        labels: data_label,
                    },
                    options: {
                        responsive: true,
                        tooltipCornerRadius: 10,
                        legend: {
                            position: "left",
                        },
                        animation: {
                            animateScale: false,
                            animateRotate: true,
                        },
                        plugins: {
                            labels: [
                                {
                                    render: "value",
                                    fontSize: 16,
                                    // fontStyle: 'bold',
                                    fontColor: "#000",
                                    fontFamily: '"Calibri"',
                                },
                            ],
                        },
                    },
                };
                var ctx = document
                    .getElementById("chart_pekerja_internal")
                    .getContext("2d");
                var PieChart_pekerja_internal = new Chart(ctx, config);
            }
        },
    });
}

function penduduk_chart() {
    var link = "get_penduduk_gta_data_chart";
    $.ajax({
        url: "Api/" + link,
        dataType: "json",
        type: "POST",
        data: {
            kunci: "YXBpa2V5bWFzamlkZ3RhLmlk",
        },
        success: function (result) {
            if (result.status == "ok") {
                var data_chart = result.data.chart;
                var data_value = $.map(data_chart, function (x, i) {
                    return [x.value];
                });
                var data_label = $.map(data_chart, function (x, i) {
                    return ["Blok " + x.label];
                });
                var data_backgroundcolor = $.map(data_label, function (x, i) {
                    return [newColorOpacity("0.8")];
                });
                var data = {
                    labels: data_label,
                    datasets: [
                        {
                            data: data_value,
                            backgroundColor: data_backgroundcolor,
                        },
                    ],
                };
                var options = {
                    legend: {
                        display: false,
                    },
                    scales: {
                        yAxes: [
                            {
                                ticks: {
                                    beginAtZero: true,
                                    suggestedMax: 100,
                                },
                                gridLines: {
                                    display: false,
                                },
                            },
                        ],
                        xAxes: [
                            {
                                gridLines: {
                                    display: false,
                                },
                                scaleLabel: {
                                    display: false,
                                    // labelString: "Usia (Tahun)",
                                },
                                barPercentage: 0.8,
                                categoryPercentage: 1,
                            },
                        ],
                    },
                    tooltips: {
                        mode: "index",
                        intersect: false,
                        callbacks: {
                            label: function (tooltipItem, data) {
                                var val =
                                    data.datasets[tooltipItem.datasetIndex]
                                        .data[tooltipItem.index];
                                return " " + val + " Jiwa";
                            },
                        },
                    },
                    plugins: {
                        labels: [
                            {
                                render: "value",
                            },
                        ],
                    },
                };
                var ctx = document
                    .getElementById("chart_penduduk")
                    .getContext("2d");
                var BarChart_jumlah = new Chart(ctx, {
                    type: "bar",
                    data: data,
                    options: options,
                });
            }
        },
    });
}

function usia_chart() {
    var link = "get_usia_data_chart";
    $.ajax({
        url: "Api/" + link,
        dataType: "json",
        type: "POST",
        data: {
            kunci: "YXBpa2V5bWFzamlkZ3RhLmlk",
        },
        success: function (result) {
            if (result.status == "ok") {
                var data_backgroundcolor = $.map(
                    result.data_label,
                    function (x, i) {
                        return [newColorOpacity("0.8")];
                    }
                );
                var data = {
                    labels: result.data_label,
                    datasets: [
                        {
                            data: result.data_value,
                            backgroundColor: data_backgroundcolor,
                        },
                    ],
                };
                var options = {
                    legend: {
                        display: false,
                    },
                    scales: {
                        yAxes: [
                            {
                                ticks: {
                                    beginAtZero: true,
                                    suggestedMax: 100,
                                },
                                gridLines: {
                                    display: false,
                                },
                            },
                        ],
                        xAxes: [
                            {
                                gridLines: {
                                    display: false,
                                },
                                scaleLabel: {
                                    display: true,
                                    labelString: "Usia (Tahun)",
                                },
                                barPercentage: 0.8,
                                categoryPercentage: 1,
                            },
                        ],
                    },
                    tooltips: {
                        mode: "index",
                        intersect: false,
                        callbacks: {
                            label: function (tooltipItem, data) {
                                var val =
                                    data.datasets[tooltipItem.datasetIndex]
                                        .data[tooltipItem.index];
                                return " " + val + " Jiwa";
                            },
                        },
                    },
                    plugins: {
                        labels: [
                            {
                                render: "value",
                            },
                        ],
                    },
                };
                var ctx = document
                    .getElementById("chart_usia")
                    .getContext("2d");
                var BarChart_usia = new Chart(ctx, {
                    type: "bar",
                    data: data,
                    options: options,
                });
            }
        },
    });
}

function agama_chart() {
    var link = "get_agama_data_chart";
    $.ajax({
        url: "Api/" + link,
        dataType: "json",
        type: "POST",
        data: {
            kunci: "YXBpa2V5bWFzamlkZ3RhLmlk",
        },
        success: function (result) {
            if (result.status == "ok") {
                var data_backgroundcolor = $.map(
                    result.data_label,
                    function (val, i) {
                        return [newColorOpacity("0.8")];
                    }
                );
                var data_label = result.data_label;
                var data_value = result.data_value;
                var data = {
                    labels: data_label,
                    datasets: [
                        {
                            data: data_value,
                            backgroundColor: data_backgroundcolor,
                        },
                    ],
                };
                var options = {
                    legend: {
                        display: false,
                    },
                    scales: {
                        yAxes: [
                            {
                                ticks: {
                                    beginAtZero: true,
                                    suggestedMax: 100,
                                },
                                gridLines: {
                                    display: false,
                                },
                            },
                        ],
                        xAxes: [
                            {
                                gridLines: {
                                    display: false,
                                },
                                scaleLabel: {
                                    display: true,
                                    labelString: "Agama",
                                },
                                barPercentage: 0.8,
                                categoryPercentage: 1,
                            },
                        ],
                    },
                    tooltips: {
                        mode: "index",
                        intersect: false,
                        callbacks: {
                            label: function (tooltipItem, data) {
                                var val =
                                    data.datasets[tooltipItem.datasetIndex]
                                        .data[tooltipItem.index];
                                return " " + val + " Jiwa";
                            },
                        },
                    },
                    plugins: {
                        labels: [
                            {
                                render: "value",
                            },
                        ],
                    },
                };
                var ctx = document
                    .getElementById("chart_agama")
                    .getContext("2d");
                var BarChart_usia = new Chart(ctx, {
                    type: "bar",
                    data: data,
                    options: options,
                });
            }
        },
    });
}

///// KONVERSI WARNA /////
function HSLtoRGB(h, s, l) {
    let r, g, b;

    const rd = (a) => {
        return Math.floor(Math.max(Math.min(a * 256, 255), 0));
    };

    const hueToRGB = (m, n, o) => {
        if (o < 0) o += 1;
        if (o > 1) o -= 1;
        if (o < 1 / 6) return m + (n - m) * 6 * o;
        if (o < 1 / 2) return n;
        if (o < 2 / 3) return m + (n - m) * (2 / 3 - o) * 6;
        return m;
    };

    const q = l < 0.5 ? l * (1 + s) : l + s - l * s;
    const p = 2 * l - q;

    r = hueToRGB(p, q, h + 1 / 3);
    g = hueToRGB(p, q, h);
    b = hueToRGB(p, q, h - 1 / 3);

    return [rd(r), rd(g), rd(b)];
}

function RGBtoHex(r, g, b) {
    return `#${r.toString(16)}${g.toString(16)}${b.toString(16)}`;
}

function newColor() {
    const hBase = Math.random();
    const newH = Math.floor(hBase * 360);
    const newL = Math.floor(Math.random() * 16) + 68;

    const [r, g, b] = HSLtoRGB(hBase, 1, newL * 0.01);

    return RGBtoHex(r, g, b);
}

function newColorOpacity(opacity) {
    const hBase = Math.random();
    const newH = Math.floor(hBase * 360);
    const newL = Math.floor(Math.random() * 16) + 68;

    const [r, g, b] = HSLtoRGB(hBase, 1, newL * 0.01);

    return "rgba(" + r + "," + g + "," + b + "," + opacity + ")";
}
///// EoF KONVERSI WARNA /////
