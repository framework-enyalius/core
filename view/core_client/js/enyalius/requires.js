/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Função que permite requisitar um template para inserir em uma parte de uma página através
 * de ajax.
 * 
 * @param {type} url
 * @returns {data}
 */
function requireServerTPL(url) {
    var dataReturn;
    jQuery.ajaxSetup({async: false});
    $.get(url,
            function (data) {
                dataReturn = data;
            }
    );
    jQuery.ajaxSetup({async: true});
    console.log(dataReturn);
    return dataReturn;
}

function requireJS(js){
    $('body').prepend('<script src="'+js+'"> </script>')
}
