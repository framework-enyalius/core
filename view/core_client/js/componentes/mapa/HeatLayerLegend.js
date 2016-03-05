/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */
function HeatLayerLegend(legenda) {
    var item;
    var html = '<a href="#" id="btnInfo'+legenda.idCamada+'">[show]</a><div id="info'+legenda.idCamada+'">Legenda layer:';
    html += '<ul class="legendaInterna">';
    for(var i in legenda.info){
        item = legenda.info[i];
        html +='<li><span class="icone" style="background-color:' + item.cor + '"></span>' + item.nome + '</li>';
    }
    html += '</ul></div>';
    return html;
}

function HeatLayerActions(legenda) {
    $("#info" + legenda.idCamada).hide();
    $("#btnInfo" + legenda.idCamada).click(function(){
        $("#info" + legenda.idCamada).toggle();
    });
}




function getCor(value, legenda) {
    for (var a in legenda) {
        if (parseFloat(legenda[a].minimo) <= value && parseFloat(legenda[a].maximo) >= value) {
            return legenda[a].cor;
        }
    }
    return '#666';
}