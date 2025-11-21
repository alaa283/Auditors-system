$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')
    }
    });
    var AllAuditsForAuditor;
    var start_date;
    var end_date;
    var cluster;
    var country;
    var city;
    var audit_scope;
    var audit_protocol;
    var categories;
    var sub_categories;

    let chart1;
    let chart2;
    let chart3;
    let chart4;
    let chart5;
    let chart6;


      $('#filter').click(function() {

        id_auditor = $('#id_auditor').val();

        start_date = $('#start_date').val();
        end_date = $('#end_date').val();

        cluster = $('#cluster').val() || 'null';
        country = $('#country').val() || 'null';
        city = $('#city').val() || 'null';

        audit_scope = $('#audit_program').val() || 'null';
        audit_protocol = $('#audit_protocol').val() || 'null';

        categories = $('#category').val() || 'null';
        sub_categories = $('#sub_category').val() || 'null';

        $.ajax({
            url: `/get-audits/${id_auditor}/${start_date}/${end_date}/${cluster}/${country}/${city}/${audit_scope}/${audit_protocol}/${categories}/${sub_categories}`,
            type: 'post',
            dataType: 'json',
            success: function(response) {

                if(id_auditor == 'null')
                {
                    // console.log(response['totalAuditsForAuditorsCount']);

                    console.log("cluster : ", cluster);
                    console.log("country : ", country);
                    console.log("city : ", city);

                    console.log("audit_scope : ", audit_scope);
                    console.log("audit_protocol : ", audit_protocol);

                    
                    const data1 = response['totalAuditsForAuditorsCount'];
                    const ctx1 = document.getElementById('myChart1').getContext('2d');

                    // Destroy the existing chart if it exists
                    if (chart1) {
                        chart1.destroy();
                    }

                    // Create a new chart
                    chart1 = new Chart(ctx1, {
                        type: 'bar',
                        data: {
                            labels: ['Number of Audits'], // Corrected to 'labels'
                            datasets: [{
                                label: 'Total Audits',
                                data: [data1],
                                backgroundColor: ['rgba(98, 89, 202, 0.2)'],
                                borderColor: ['rgb(98, 89, 202)'],
                                borderWidth: 1,
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    ticks: {
                                        stepSize: 1,
                                        }
                                }
                            }
                        },
                    });

                    const labels2 = [];
                    const dataCounts2 = [];

                    $.each(response['AuditScopes'],function(key,value){
                        labels2.push(value['name']); // Add the auditor name to labels
                        dataCounts2.push(value['audit_count']); // Add the audit count to data
                    })

                    const ctx2 = document.getElementById('myChart2').getContext('2d');

                    // Destroy the existing chart if it exists
                    if (chart2) {
                        chart2.destroy();
                    }

                    // Create a new chart
                    chart2 = new Chart(ctx2, {
                        type: 'bar',
                        data: {
                            labels: labels2, // Corrected to 'labels'
                            datasets: [{
                                label: 'Total Audits - Lead Auditor',
                                data: dataCounts2,
                                backgroundColor: [
                                    'rgba(98, 89, 202, 0.2)',
                                    'rgba(1, 184, 255, 0.2)',
                                    'rgba(255, 155, 33, 0.2)',
                                    'rgba(0, 204, 204, 0.2)',
                                ],
                                borderColor: [
                                    'rgb(98, 89, 202)',
                                    'rgb(1, 184, 255)',
                                    'rgb(255, 155, 33)',
                                    'rgb(0, 204, 204)',
                                ],
                                borderWidth: 1,
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    ticks: {
                                        stepSize: 1,
                                        }
                                }
                            }
                        },
                    });

                    const labels3 = [];
                    const dataCounts3 = [];

                    $.each(response['totalCriticalitys'],function(key,value){
                        labels3.push(value['f_rating']); // Add the auditor name to labels
                        dataCounts3.push(value['rating_count']); // Add the audit count to data
                    })

                    const ctx3 = document.getElementById('myChart3').getContext('2d');

                    // Destroy the existing chart if it exists
                    if (chart3) {
                        chart3.destroy();
                    }

                    // Create a new chart
                    chart3 = new Chart(ctx3, {
                        type: 'bar',
                        data: {
                            labels: labels3, // Corrected to 'labels'
                            datasets: [{
                                label: 'Total Audits - Criticality',
                                data: dataCounts3,
                                backgroundColor: [
                                    'rgba(98, 89, 202, 0.2)',
                                    'rgba(1, 184, 255, 0.2)',
                                    'rgba(255, 155, 33, 0.2)',
                                    'rgba(0, 204, 204, 0.2)',
                                ],
                                borderColor: [
                                    'rgb(98, 89, 202)',
                                    'rgb(1, 184, 255)',
                                    'rgb(255, 155, 33)',
                                    'rgb(0, 204, 204)',
                                ],
                                borderWidth: 1,
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    ticks: {
                                        stepSize: 1,
                                        }
                                }
                            }
                        },
                    });

                    const labels4 = [];
                    const dataCounts4 = [];

                    $.each(response['criticalityCountss'],function(key,value){
                        labels4.push(key); // Add the auditor name to labels
                        dataCounts4.push(value); // Add the audit count to data
                    })

                    console.log('criticality',labels4)
                    console.log('criticalityCountss',dataCounts4)

                    const ctx4 = document.getElementById('myChart4').getContext('2d');

                    //Destroy the existing chart if it exists
                    if (chart4) {
                        chart4.destroy();
                    }

                    // Create a new chart
                    chart4 = new Chart(ctx4, {
                        type: 'bar',
                        data: {
                            labels: labels4, // Corrected to 'labels'
                            datasets: [{
                                label: 'Total Audits - Criticality',
                                data: dataCounts4,
                                backgroundColor: [
                                    'rgba(98, 89, 202, 0.2)',
                                    'rgba(1, 184, 255, 0.2)',
                                    'rgba(255, 155, 33, 0.2)',
                                    'rgba(0, 204, 204, 0.2)',
                                    'rgba(253, 96, 116, 0.2)',
                                ],
                                borderColor: [
                                    'rgb(98, 89, 202)',
                                    'rgb(1, 184, 255)',
                                    'rgb(255, 155, 33)',
                                    'rgb(0, 204, 204)',
                                    'rgb(253, 96, 116)',
                                ],
                                borderWidth: 1,
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    ticks: {
                                        stepSize: 1,
                                        }
                                }
                            }
                        },
                    });

                    const labels5 = [];
                    const dataCounts5 = [];

                    $.each(response['CategoryScope'],function(key,value){
                        labels5.push(value['category_name']); // Add the auditor name to labels
                        dataCounts5.push(value['category_count']); // Add the audit count to data
                    })

                    const ctx5 = document.getElementById('myChart5').getContext('2d');

                    // Destroy the existing chart if it exists
                    if (chart5) {
                        chart5.destroy();
                    }

                    // Create a new chart
                    chart5 = new Chart(ctx5, {
                        type: 'bar',
                        data: {
                            labels: labels5, // Corrected to 'labels'
                            datasets: [{
                                label: 'Total Audits - Lead Auditor 1',
                                data: dataCounts5,
                                backgroundColor: [
                                    'rgba(98, 89, 202, 0.2)',
                                    'rgba(1, 184, 255, 0.2)',
                                    'rgba(255, 155, 33, 0.2)',
                                    'rgba(0, 204, 204, 0.2)',
                                ],
                                borderColor: [
                                    'rgb(98, 89, 202)',
                                    'rgb(1, 184, 255)',
                                    'rgb(255, 155, 33)',
                                    'rgb(0, 204, 204)',
                                ],
                                borderWidth: 1,
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    ticks: {
                                        stepSize: 1,
                                        }
                                }
                            }
                        },
                    });

                    const labels6 = [];
                    const dataCounts6 = [];

                    $.each(response['SubCategoryScope'],function(key,value){
                        labels6.push(value['sub_category_name']); // Add the auditor name to labels
                        dataCounts6.push(value['sub_category_count']); // Add the audit count to data
                    })

                    console.log(labels6)
                    console.log(dataCounts6)

                    const ctx6 = document.getElementById('myChart6').getContext('2d');

                    // Destroy the existing chart if it exists
                    if (chart6) {
                        chart6.destroy();
                    }

                    // Create a new chart
                    chart6 = new Chart(ctx6, {
                        type: 'bar',
                        data: {
                            labels: labels6, // Corrected to 'labels'
                            datasets: [{
                                label: 'Total Audits - Lead Auditor 1',
                                data: dataCounts6,
                                backgroundColor: [
                                    'rgba(98, 89, 202, 0.2)',
                                    'rgba(1, 184, 255, 0.2)',
                                    'rgba(255, 155, 33, 0.2)',
                                    'rgba(0, 204, 204, 0.2)',
                                ],
                                borderColor: [
                                    'rgb(98, 89, 202)',
                                    'rgb(1, 184, 255)',
                                    'rgb(255, 155, 33)',
                                    'rgb(0, 204, 204)',
                                ],
                                borderWidth: 1,
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    ticks: {
                                        stepSize: 1,
                                        }
                                }
                            }
                        },
                    });
                }

                else
                {
                    const data1 = response.totalAuditsForAuditor;
                    const ctx1 = document.getElementById('myChart1').getContext('2d');

                    // Destroy the existing chart if it exists
                    if (chart1) {
                        chart1.destroy();
                    }

                    // Create a new chart
                    chart1 = new Chart(ctx1, {
                        type: 'bar',
                        data: {
                            labels: ['Number of Audits'], // Corrected to 'labels'
                            datasets: [{
                                label: 'Total Audits',
                                data: [data1],
                                backgroundColor: ['rgba(98, 89, 202, 0.2)'],
                                borderColor: ['rgb(98, 89, 202)'],
                                borderWidth: 1,
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    ticks: {
                                        stepSize: 1,
                                        }
                                }
                            }
                        },
                    });

                    const labels2 = [];
                    const dataCounts2 = [];

                    $.each(response['AuditScope'],function(key,value){
                        labels2.push(value['name']); // Add the auditor name to labels
                        dataCounts2.push(value['audit_count']); // Add the audit count to data
                    })

                    const ctx2 = document.getElementById('myChart2').getContext('2d');

                    // Destroy the existing chart if it exists
                    if (chart2) {
                        chart2.destroy();
                    }

                    // Create a new chart
                    chart2 = new Chart(ctx2, {
                        type: 'bar',
                        data: {
                            labels: labels2, // Corrected to 'labels'
                            datasets: [{
                                label: 'Total Audits - Lead Auditor',
                                data: dataCounts2,
                                backgroundColor: [
                                    'rgba(98, 89, 202, 0.2)',
                                    'rgba(1, 184, 255, 0.2)',
                                    'rgba(255, 155, 33, 0.2)',
                                    'rgba(0, 204, 204, 0.2)',
                                ],
                                borderColor: [
                                    'rgb(98, 89, 202)',
                                    'rgb(1, 184, 255)',
                                    'rgb(255, 155, 33)',
                                    'rgb(0, 204, 204)',
                                ],
                                borderWidth: 1,
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    ticks: {
                                        stepSize: 1,
                                        }
                                }
                            }
                        },
                    });

                    const labels3 = [];
                    const dataCounts3 = [];

                    $.each(response['totalCriticality'],function(key,value){
                        labels3.push(value['rating']); // Add the auditor name to labels
                        dataCounts3.push(value['rating_count']); // Add the audit count to data
                    })

                    const ctx3 = document.getElementById('myChart3').getContext('2d');

                    // Destroy the existing chart if it exists
                    if (chart3) {
                        chart3.destroy();
                    }

                    // Create a new chart
                    chart3 = new Chart(ctx3, {
                        type: 'bar',
                        data: {
                            labels: labels3, // Corrected to 'labels'
                            datasets: [{
                                label: 'Total Audits - Criticality',
                                data: dataCounts3,
                                backgroundColor: [
                                    'rgba(98, 89, 202, 0.2)',
                                    'rgba(1, 184, 255, 0.2)',
                                    'rgba(255, 155, 33, 0.2)',
                                    'rgba(0, 204, 204, 0.2)',
                                ],
                                borderColor: [
                                    'rgb(98, 89, 202)',
                                    'rgb(1, 184, 255)',
                                    'rgb(255, 155, 33)',
                                    'rgb(0, 204, 204)',
                                ],
                                borderWidth: 1,
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    ticks: {
                                        stepSize: 1,
                                        }
                                }
                            }
                        },
                    });

                    const labels4 = [];
                    const dataCounts4 = [];

                    $.each(response['criticalityCounts'],function(key,value){
                        labels4.push(key); // Add the auditor name to labels
                        dataCounts4.push(value); // Add the audit count to data
                    })

                    console.log('criticality',labels4)
                    console.log('criticalityCounts',dataCounts4)

                    const ctx4 = document.getElementById('myChart4').getContext('2d');

                    //Destroy the existing chart if it exists
                    if (chart4) {
                        chart4.destroy();
                    }

                    // Create a new chart
                    chart4 = new Chart(ctx4, {
                        type: 'bar',
                        data: {
                            labels: labels4, // Corrected to 'labels'
                            datasets: [{
                                label: 'Total Audits - Criticality',
                                data: dataCounts4,
                                backgroundColor: [
                                    'rgba(98, 89, 202, 0.2)',
                                    'rgba(1, 184, 255, 0.2)',
                                    'rgba(255, 155, 33, 0.2)',
                                    'rgba(0, 204, 204, 0.2)',
                                    'rgba(253, 96, 116, 0.2)',
                                ],
                                borderColor: [
                                    'rgb(98, 89, 202)',
                                    'rgb(1, 184, 255)',
                                    'rgb(255, 155, 33)',
                                    'rgb(0, 204, 204)',
                                    'rgb(253, 96, 116)',
                                ],
                                borderWidth: 1,
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    ticks: {
                                        stepSize: 1,
                                        }
                                }
                            }
                        },
                    });

                    const labels5 = [];
                    const dataCounts5 = [];

                    $.each(response['TotalCategories'],function(key,value){
                        labels5.push(value['name']); // Add the auditor name to labels
                        dataCounts5.push(value['category_count']); // Add the audit count to data
                    })

                    const ctx5 = document.getElementById('myChart5').getContext('2d');

                    // Destroy the existing chart if it exists
                    if (chart5) {
                        chart5.destroy();
                    }

                    // Create a new chart
                    chart5 = new Chart(ctx5, {
                        type: 'bar',
                        data: {
                            labels: labels5, // Corrected to 'labels'
                            datasets: [{
                                label: 'Total Audits - Lead Auditor',
                                data: dataCounts5,
                                backgroundColor: [
                                    'rgba(98, 89, 202, 0.2)',
                                    'rgba(1, 184, 255, 0.2)',
                                    'rgba(255, 155, 33, 0.2)',
                                    'rgba(0, 204, 204, 0.2)',
                                ],
                                borderColor: [
                                    'rgb(98, 89, 202)',
                                    'rgb(1, 184, 255)',
                                    'rgb(255, 155, 33)',
                                    'rgb(0, 204, 204)',
                                ],
                                borderWidth: 1,
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    ticks: {
                                        stepSize: 1,
                                        }
                                }
                            }
                        },
                    });

                    const labels6 = [];
                    const dataCounts6 = [];

                    $.each(response['SubCategoryScope'],function(key,value){
                        labels6.push(value['sub_category_name']); // Add the auditor name to labels
                        dataCounts6.push(value['sub_category_count']); // Add the audit count to data
                    })

                    const ctx6 = document.getElementById('myChart6').getContext('2d');

                    // Destroy the existing chart if it exists
                    if (chart6) {
                        chart6.destroy();
                    }

                    // Create a new chart
                    chart6 = new Chart(ctx6, {
                        type: 'bar',
                        data: {
                            labels: labels6, // Corrected to 'labels'
                            datasets: [{
                                label: 'Total Audits - Lead Auditor 1',
                                data: dataCounts6,
                                backgroundColor: [
                                    'rgba(98, 89, 202, 0.2)',
                                    'rgba(1, 184, 255, 0.2)',
                                    'rgba(255, 155, 33, 0.2)',
                                    'rgba(0, 204, 204, 0.2)',
                                ],
                                borderColor: [
                                    'rgb(98, 89, 202)',
                                    'rgb(1, 184, 255)',
                                    'rgb(255, 155, 33)',
                                    'rgb(0, 204, 204)',
                                ],
                                borderWidth: 1,
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    ticks: {
                                        stepSize: 1,
                                        }
                                }
                            }
                        },
                    });
                }
            },
            error: function(xhr, status, error) {
                console.error('AJAX Error:', status, error);
                console.log('Response:', xhr.responseText);
            },

        });
      });

      $('#id_auditor').change(function() 
      {
        var selectedValue = $(this).val();

        if (selectedValue === 'null') 
        {
            $('#cluster-1').css('display', 'block');
            $('#country-2').css('display', 'block');
            $('#city-3').css('display', 'block');
            $('#AuditProgram').css('display', 'block');
            $('#AuditProtocol').css('display', 'block');
            $('#Category').css('display', 'block');
            $('#SubCategory').css('display', 'block');
        } 
        else 
        {
            $('#cluster-1').css('display', 'none');
            $('#country-2').css('display', 'none');
            $('#city-3').css('display', 'none');
            $('#AuditProgram').css('display', 'none');
            $('#AuditProtocol').css('display', 'none');
            $('#Category').css('display', 'none');
            $('#SubCategory').css('display', 'none');
        }
      });

      $('#audit_program').change(function(){
        var id_audit_program = $(this).val();
        $.ajax({
            url: '/get-audit-scope-char/' + id_audit_program,
            type: 'post',
            dataType: 'json',
            success: function(response)
            {
                // console.log(id_audit_program)
                $('#audit_protocol').find('option:not(:first)').remove();
                $('#sub_category').find('option:not(:first)').remove();
                if(response['audit_scope'].length > 0)
                {
                    $.each(response['audit_scope'],function(key,value){
                        $('#audit_protocol').append("<option value='" +value['a_id']+"'>" + value['a_name']+"</option>");
                    })
                }
                $('#category').find('option:not(:first)').remove();
                if(response['GetCategories'].length > 0)
                {
                    $.each(response['GetCategories'],function(key,value){
                        $('#category').append("<option value='" +value['c_id']+"'>" + value['c_name']+"</option>");
                    })
                }
            },
            error: function(xhr, status, error) {
                console.error('AJAX Error:', status, error);
                console.log('Response:', xhr.responseText);
            }

        });
    })

     $('#category').change(function(){
            var id_category = $('#category').val();
        $.ajax({
            url: '/get-sub-categories/' + id_category,
            type: 'post',
            dataType: 'json',
            success: function(response)
            {
                // console.log(id_audit_program)
                $('#sub_category').find('option:not(:first)').remove();
                if(response['GetSubCategories'].length > 0)
                {
                    $.each(response['GetSubCategories'],function(key,value){
                        $('#sub_category').append("<option value='" +value['sc_id']+"'>" + value['sc_name']+"</option>");
                    })
                }          

            },
            error: function(xhr, status, error) {
                console.error('AJAX Error:', status, error);
                console.log('Response:', xhr.responseText);
            }

        });
    })