$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')
    }
});

$(document).ready(function(){
    var id_country;

    $('#factory').change(function(){
        var id_factory = $(this).val();
        $.ajax({
            url: '/get-factory/' + id_factory,
            type: 'post',
            dataType: 'json',
            success: function(response)
            {
                $.each(response['factory'],function(key,value){
                    id_country = value['country'];
                    // console.log(value['country'])

                    $.ajax({
                        url: '/get-country/' + id_country,
                        type: 'post',
                        dataType: 'json',
                        success: function(response)
                        {
                            $('#country').find('option').remove();

                                $.each(response['country'],function(key,value){
                                    $('#country').append("<option value='" +value['id']+"'>" + value['name']+"</option>");
                                    // console.log(value['country'])
                                })
                        }
                    });

                    console.log(id_country)

                    $.ajax({
                        url: '/get-auditor/' +id_country,
                        type: 'post',
                        dataType: 'json',
                        success: function(response)
                        {                                        
                            $('#auditor').find('option:not(:first)').remove();
                            if(response['auditor'].length > 0)
                            {
                                $.each(response['auditor'],function(key,value){
                                    $('#auditor').append("<option value='" +value['id']+"'>" + value['name']+"</option>");
                                })
                            }
                        },
                        error: function(xhr, status, error) {
                            console.error('AJAX Error:', status, error);
                            console.log('Response:', xhr.responseText);
                        }
                    });
                        // console.log(id_category);
                })
            },
            error: function(xhr, status, error) {
                console.error('AJAX Error:', status, error);
                console.log('Response:', xhr.responseText);
            }
            
        });

    });

    $('#audit_program').change(function(){
        var id_auditor = $('#auditor').val();
        var id_audit_program = $(this).val();
        $.ajax({
            url: '/get-audit-scope/' + id_audit_program + '/' + id_auditor,
            type: 'post',
            dataType: 'json',
            success: function(response)
            {
                // console.log(id_auditor)
                console.log("Audit Program : ",id_audit_program)
                $('#audit_protocol').find('option:not(:first)').remove();
                if(response['audit_scope'].length > 0)
                {
                    $.each(response['audit_scope'],function(key,value){
                        $('#audit_protocol').append("<option value='" +value['id_audit_program']+"'>" + value['name']+"</option>");
                        console.log("Audit Protocol id : ",value['id_audit_program'])
                        console.log("Audit Program name : ",value['name'])
                    })
                }
            },
            error: function(xhr, status, error) {
                console.error('AJAX Error:', status, error);
                console.log('Response:', xhr.responseText);
            }

        });
    })
      
});