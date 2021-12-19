Eny.Modal = function(obj) {

    //adiciona a modal ID
    var tpl = $('#EnyModalTPL').html();
    tpl = Eny.processaTPL(tpl, obj, 'data');

    $("body").append(tpl);

    this.eventAppend = function(){
        if (obj.tipo == 'AJAX') {
            $('.' + obj.classLink).click(function(e) {
                e.preventDefault();
    
                var title = $(this).attr('title');
                title = title ? title : obj.titulo;
                $("#" + obj.id + ' .modal-title').html(title);
    
                $.get($(this).attr('href'), function(data, textStatus, jqXHR) {
                    $("#" + obj.id + " .modal-body").html(data);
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