Eny.Modal = function(obj) {

    //adiciona a modal ID
    var tpl = $('#EnyModalTPL').html();
    tpl = Eny.processaTPL(tpl, obj, 'data');

    $("body").append(tpl);

    this.eventAppend = function(){
        var funcaoAdicional = false;
        if(typeof arguments[0] != 'undefined' && typeof arguments[0] == 'function'){
            funcaoAdicional = arguments[0]; 
        }
        if (obj.tipo == 'AJAX') {
            $('.' + obj.classLink).click(function(e) {
                e.preventDefault();
    
                var title = $(this).attr('title');
                title = title ? title : obj.titulo;
                $("#" + obj.id + ' .modal-title').html(title);
                var link = this;
                $.get($(this).attr('href'), function(data, textStatus, jqXHR) {
                    $("#" + obj.id + " .modal-body").html(data);
                    if(funcaoAdicional){                        
                        funcaoAdicional(link, obj)
                    }
                    $("#" + obj.id).modal('show');
                }).fail(function() {
                    alert( "Não foi possível encontrar a página!" );
                });    
    
                return false;
            });
        }
    }

    this.eventAppend();

};

/**
 * Método que reaplica o evento na modal geral. 
 * 
 * Talves seria interessante reaplicar a todas as modais.
 */
Eny.Modal.refresh = function(){
    enyModal.modalGeral.eventAppend();
};