$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')
    }
});

// Get the current URL
const url = window.location.href;

// Split the URL by '/' and get the last part, which is the ID
const parts = url.split('/');
const id = parts[parts.length - 1];

var id_lead_auditor = $('#program').val();
var id_category = $('#category').val();
var id_sub_category = $('#sub_category').attr('value');

console.log('ID : ', id);
console.log('ID Category : ', id_category);
console.log('ID Sub Category : ', id_sub_category);

let business_critical = "Business Critical";
let critical = "Critical";
let major = "Major";
let minor = "Minor";
let IssuesCount = 0;

let BusinessCritical = false;
let Critical = false;
let Major = false;
let Minor = false;
let Observation = false;

$(document).ready(function()
{
    $.ajax({
            url: '/sub_categories/' + id_category,
            type: 'post',
            dataType: 'json',
            success: function(response)
            {
                $('#sub_category').find('option:not(:first)').remove();
                $('#content_find').find('tr').remove();
                if(response['sub_categories'].length > 0)
                {
                    $.each(response['sub_categories'],function(key,value){
                        $('#sub_category').append("<option value='" +value['id']+"'"+
                        (value['id'] == $('#sub_category').attr('value') ? "selected" : "")
                        +">" + value['name']+"</option>");
                    })
                }
            }
    });

    $.ajax({
        url: '/confirm-issues/' + id + '/' + id_category + '/' + id_sub_category,
        type: 'post',
        dataType: 'json',
        success: function(response)
        {
            let TextIssues;

            $.each(response['issues_findings'],function(key,value)
            {
                TextIssues = value['issues'];

                IssuesCount = value['number_of_Observation'];
                console.log(value['number_of_Observation'])
            });

            let ArrayIssues = JSON.parse(TextIssues);  // Converts to an array
            console.log(ArrayIssues);

            if (ArrayIssues != null) 
            {
                for (let i = 0; i < ArrayIssues.length; i++) 
                    {
                        $.each(response['issues'],function(key,value)
                        {

                            if (value['id'] == ArrayIssues[i]) 
                            {
                                // console.log('ID: ' + value['id'] + ' Title: ' + value['title'])
                                
                                $('.table tbody.all_data2').append(
                                    "<tr><td id='issue_test'>  <input class='form-check-input' style='margin-right: 1em;' type='checkbox' value='"
                                +value['id']+ "' id='title_"+value['id']+"' name='issues[]' checked>"+
                                "</td><td>"+value['title']+"</td><td class='"+
                                (value['criticality'] == business_critical ? "black-business" :
                                (value['criticality'] == critical ? "red-critical" : 
                                (value['criticality'] == major ? "orange-major" : 
                                (value['criticality'] == minor ? "yellow-minor" : ""))))
                                +"' id='issue_test'>"+(value['criticality'] == null ? " " : value['criticality'])
                                +"</td></tr>"
                                );
                            }
                        });
                    }
            }

        }
    });


});

$('#category').change(function(){
    var id_category = $(this).val();
    $.ajax({
        url: '/sub_categories/' + id_category,
        type: 'post',
        dataType: 'json',
        success: function(response)
            {
                $('#sub_category').find('option:not(:first)').remove();
                $('#content_find').find('tr').remove();
                if(response['sub_categories'].length > 0)
                {
                    $.each(response['sub_categories'],function(key,value){
                    $('#sub_category').append("<option value='" +value['id']+"'"+(value['id']==$('#sub_category').val() ? 'selected': '')+">" + value['name']+"</option>");
                    })
                }
            }
    });
        // console.log(id_category);
});
$('meta[name="csrf-token"]').attr('content');

function fetchIssues(id_sub_category, id_category) {
    $.ajax({
        url: '/issues-find/',
        type: 'get',
        data: {
            id_sub_category: id_sub_category,
            id_category: id_category,
        },
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')  // إضافة الـ CSRF Token هنا
        },
        dataType: 'json',
        success: function(response) {
            $('#content_find').find('tr').remove();

            if (response['issues'].length > 0) {
                $.each(response['issues'], function(key, value) {
                    $('#content_find').append("<tr><td id='issue_test'>  <input class='form-check-input' style='margin-right: 1em;' type='checkbox' value='"
                    + value['id'] + "' id='title_" + value['id'] + "'>" +
                    "</td><td>" + value['title'] + "</td><td class='" +
                    (value['criticality'] == 'Business Critical' ? "black-business" :
                    (value['criticality'] == 'Critical' ? "red-critical" :
                    (value['criticality'] == 'Major' ? "orange-major" :
                    (value['criticality'] == 'Minor' ? "yellow-minor" : ""))))
                    + "' id='issue_test'>" + (value['criticality'] == null ? " " : value['criticality']) + "</td></tr>");
                });
            }
        }
    });
}

if (id_lead_auditor == 2 || id_lead_auditor == 3) {
    $('#category').change(function() {
        var id_category = $(this).val();
        var id_sub_category = null;
        fetchIssues(id_sub_category, id_category);
    });
}
else {
    $('#sub_category').change(function() {
        var id_sub_category = $(this).val();
        var id_category = $('#category').val();
        fetchIssues(id_sub_category, id_category);
    });
}



$("#search").on('keyup', function(){
    var value = $(this).val().toLowerCase();
    $(".all_data tr").each(function () {
       if ($(this).text().toLowerCase().search(value) > -1) 
        {
          $(this).show();
          $(this).prev('#issue_test').last().show();
        } 
        else
        {
          $(this).hide();
        }
    });
});

$("#delete_issues").on('click', function(){

    BusinessCritical = false;Critical = false;Major = false;Minor = false;Observation = false;

    var add_iss = $('.all_data2 input').not(':checked');
    $('.table tbody.all_data').append(add_iss.prop('checked', false).removeAttr('name').removeAttr('checked', false).parents('tr'));

    const checkboxes = document.querySelectorAll('input[name="issues[]"]:checked');
    const count = checkboxes.length;
    $('#number_of_Observation').val(count);



    $('#issues_table tbody tr').each(function() {
        // This refers to the current row
        $(this).find('td:nth-child(3)').each(function() {
            // This refers to the current cell
            const cellValue = $(this).text().trim(); // Get the text of the cell

            if (cellValue == 'Business Critical') 
            {
                $('#rating').val('Business Critical');
                BusinessCritical = true; // Set the flag for Business Critical
            } 
            else if(cellValue == 'Critical')
            {
                Critical = true;
            }
            else if(cellValue == 'Major')
            {
                Major = true;
            }
            else if(cellValue == 'Minor')
            {
                Minor = true;
            }
            else if(cellValue == '')
            {
                Observation = true;
            }

            if (!BusinessCritical && !Critical && !Major && !Minor)
            {
                $('#rating').val('Observation'); // Set to Observation if no other flags are found
                return false; // Exit the loop early
            }


            if (!BusinessCritical) 
            {
                if (Critical) 
                {
                    $('#rating').val('Critical');
                }

                else if(Major)
                {
                    $('#rating').val('Major');
                }

                else if(Minor)
                {
                    $('#rating').val('Minor');
                }
            }
        });
    });
});

$("#add_issues").on('click', function(){

    BusinessCritical = false;Critical = false;Major = false;Minor = false;Observation = false;
    
    var add_iss = $('.all_data input:checked');
    $('.table tbody.all_data2').append(add_iss.attr('name', 'issues[]').attr('checked', true).parents('tr'));

    const checkboxes = document.querySelectorAll('input[name="issues[]"]:checked');
    const count = checkboxes.length;
    $('#number_of_Observation').val(count);
    console.log('Checked items: ' + count)

    $('#issues_table tbody tr').each(function() {
        // This refers to the current row
        $(this).find('td:nth-child(3)').each(function() {
            // This refers to the current cell
            const cellValue = $(this).text(); // Get the text of the cell
            console.log(cellValue); // Output the cell value
           
            if (cellValue == 'Business Critical') 
            {
                $('#rating').val('Business Critical');
                BusinessCritical = true; // Set the flag for Business Critical
            } 
            else if(cellValue == 'Critical')
            {
                Critical = true;
            }
            else if(cellValue == 'Major')
            {
                Major = true;
            }
            else if(cellValue == 'Minor')
            {
                Minor = true;
            }
            else if(cellValue == '')
            {
                Observation = true;
            }

            if (!BusinessCritical && !Critical && !Major && !Minor)
            {
                $('#rating').val('Observation'); // Set to Observation if no other flags are found
                return false; // Exit the loop early
            }


            if (!BusinessCritical) 
            {
                if (Critical) 
                {
                    $('#rating').val('Critical');
                }

                else if(Major)
                {
                    $('#rating').val('Major');
                }

                else if(Minor)
                {
                    $('#rating').val('Minor');
                }
            }
        });
    });
});

$(function(){

    var $sections = $('.form-section');

    function navigateTo(index){
        $sections.removeClass('current').eq(index).addClass('current');
    
        $('.form-navigation .pervious').toggle(index>0);
        var atTheEnd = index >= $sections.length - 1;
        $('.form-navigation .next').toggle(!atTheEnd);
        $('.form-navigation [Type=submit]').toggle(atTheEnd);

        const step = document.querySelector('.step'+index);
        step.style.color = "#f7812d";
    }

    function curtIndex() {
        return $sections.index($sections.filter('.current'));
    }

    $('.form-navigation .pervious').click(function(){
        navigateTo(curtIndex() - 1);
        // step.style.color = "#ffffff";
    })

    $('.form-navigation .next').click(function(){
        $('.finding-form').parsley().whenValidate({
            group:'block-'+curtIndex()
        }).done(function(){
            navigateTo(curtIndex() + 1);
        });
    })

    $sections.each(function(index,section){
        $(section).find(':input').attr('data-parsley-group','block-'+index)
    });

    navigateTo(0);
}); 

