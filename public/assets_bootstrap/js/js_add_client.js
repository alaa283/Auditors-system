$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')
    }
    });

    $(document).ready(function(){
    $('#country').change(function(){
        var id_country = $(this).val();
        $.ajax({
            url: '/get_cities/' + id_country,
            type: 'post',
            dataType: 'json',
            success: function(response)
            {
                $('#city').find('option:not(:first)').remove();
                if(response['cities'].length > 0)
                {
                    $.each(response['cities'],function(key,value){
                        $('#city').append("<option value='" +value['id']+"'>" + value['name']+"</option>");
                    })
                }
            }
        });
        // console.log(id_category);
    })
});