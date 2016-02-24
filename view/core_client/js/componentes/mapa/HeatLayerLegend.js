/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */
function HeatLayerLegend(item) {
    return '<div>Legenda layer:</div>';
}

function heatLayerFormater(feature, resolution) {

    var data = feature.getProperties();
    if (isNull(data.dados) || isNull(data.legenda) || isNull(data.codGeo)) {
        alert("Para Usar o HeatLayer você deve possuir as seguintes propriedades em seu GEOJSON")
    }

    var dataGlobal = eval(data.dados);
    var legenda = eval(data.legenda);

    var valor = dataGlobal[data.codGeo];
    var cor = getCor(valor, legenda);

    return [new ol.style.Style({
            fill: new ol.style.Fill({
                color: cor
            })
        })];
}


function getCor(value, legenda) {
    for (var a in legenda) {
        if (parseFloat(legenda[a].minimo) <= value && parseFloat(legenda[a].maximo) >= value) {
            return legenda[a].cor;
        }
    }
    return '#666';
}