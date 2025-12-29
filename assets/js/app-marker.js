var map = L.map("mapid").setView([0.854198761767967, 99.57166550126928], 12);

var basemap = L.tileLayer(
  "https://{s}.google.com/vt/lyrs=s&x={x}&y={y}&z={z}",
  {
    maxZoom: 20,
    subdomains: ["mt0", "mt1", "mt2", "mt3"],
    attribution: 'Google | <a href="#">unsorry@2020</a>',
  }
);
basemap.addTo(map);

var titikdesa = L.geoJson(null, {
  pointToLayer: function (feature, latlng) {
    return L.marker(latlng, {
      interactive: false,
    });
  },
  onEachFeature: function (feature, layer) {
    var content = layer.feature.properties.Desa.toString();
    layer.bindTooltip(content, {
      direction: "center",
      permanent: true,
      className: "styleLabelDesa",
      offset: [0, 22],
    });
  },
});
$.getJSON(
  "http://localhost/Kmeans2/assets/data/titikdesa.geojson",
  function (data) {
    titikdesa.addData(data);
    map.addLayer(titikdesa);
  }
);

var titikkecamatan = L.geoJson(null, {
  pointToLayer: function (feature, latlng) {
    return L.marker(latlng, {
      interactive: false,
    });
  },
  onEachFeature: function (feature, layer) {
    var content = "Kec. " + layer.feature.properties.Kecamatan.toString();
    layer.bindTooltip(content, {
      direction: "center",
      permanent: true,
      className: "styleLabelKecamatan",
      offset: [0, 24],
    });
  },
});
$.getJSON(
  "http://localhost/Kmeans2/assets/data/titikkecamatan.geojson",
  function (data) {
    titikkecamatan.addData(data);
    map.addLayer(titikkecamatan);
    map.fitBounds(titikkecamatan.getBounds());
  }
);

resetLabels([titikdesa, titikkecamatan]);
map.on("zoomend", function () {
  if (map.getZoom() <= 20) {
    map.removeLayer(titikdesa);
    resetLabels([titikkecamatan]);
  } else if (map.getZoom() > 20) {
    map.addLayer(titikdesa);
    resetLabels([titikdesa, titikkecamatan]);
  }
});
map.on("move", function () {
  resetLabels([titikdesa, titikkecamatan]);
});
map.on("layeradd", function () {
  resetLabels([titikdesa, titikkecamatan]);
});
map.on("layerremove", function () {
  resetLabels([titikdesa, titikkecamatan]);
});

L.control
  .scale({
    maxWidth: 150,
    imperial: false,
  })
  .addTo(map);
