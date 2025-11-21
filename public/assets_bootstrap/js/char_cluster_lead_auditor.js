$(document).ready(function() {
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content') // Ensure correct CSRF token usage
        }
    });

    let chart1; // Declare the chart variable outside the function

    $('#filter').click(function() {
        let start_date = $('#start_date').val();
        let end_date = $('#end_date').val();
        let lead = $('#lead').val();

        $.ajax({
            url: '/get-lead-auditor/' + start_date + '/' + end_date + '/' + lead,
            type: 'post',
            dataType: 'json',
            success: function(response) {

                const labelsAuditProgramNameEmea = [];
                const datasetsEmea = []; // To hold datasets

                $('#table-lead').css('display', 'block');

                $('#table-lead #thead-names').find('th:not(:first)').remove();
                $('#table-lead #emea').find('td').remove();
                $.each(response['totalLeadByEmeaSocial'],function(key,value){
                    labelsAuditProgramNameEmea.push(value['audit_program_name']); // Add the auditor name to labels
                    $('#table-lead #thead-names').append('<th scope="col">' + value['audit_program_name'] + '</th>');
                    $('#table-lead #emea').append('<td scope="col">' + value['total_lead'] + '</td>');
                    datasetsEmea.push(value['total_lead'])
                });

                const datasetsChina = []; // To hold datasets

                $('#table-lead #china').find('td').remove();
                $.each(response['totalLeadByChinaSocial'],function(key,value){
                    $('#table-lead #china').append('<td scope="col">' + value['total_lead'] + '</td>');
                    datasetsChina.push(value['total_lead'])
                });

                const datasetsSasia = []; // To hold datasets

                $('#table-lead #s_asia').find('td').remove();
                $.each(response['totalLeadByS_asiaSocial'],function(key,value){
                    $('#table-lead #s_asia').append('<td scope="col">' + value['total_lead'] + '</td>');
                    datasetsSasia.push(value['total_lead'])
                });

                const datasetsSEasia = []; // To hold datasets

                $('#table-lead #se_asia').find('td').remove();
                $.each(response['totalLeadBySE_asiaSocial'],function(key,value){
                    $('#table-lead #se_asia').append('<td scope="col">' + value['total_lead'] + '</td>');
                    datasetsSEasia.push(value['total_lead'])
                });

                const datasetsAmericas = []; // To hold datasets

                $('#table-lead #americas').find('td').remove();
                $.each(response['totalLeadByAmericasSocial'],function(key,value){
                    $('#table-lead #americas').append('<td scope="col">' + value['total_lead'] + '</td>');
                    datasetsSEasia.push(value['total_lead'])
                });

                const datasetsTurkey = []; // To hold datasets

                $('#table-lead #turkey').find('td').remove();
                $.each(response['totalLeadByTurkeySocial'],function(key,value){
                    $('#table-lead #turkey').append('<td scope="col">' + value['total_lead'] + '</td>');
                    datasetsSEasia.push(value['total_lead'])
                });

                const ctx1 = document.getElementById('myChart1').getContext('2d');

                // Destroy the existing chart if it exists
                if (chart1) {
                    chart1.destroy();
                }

                // Create a new stacked bar chart using Chart.js
                chart1 = new Chart(ctx1, {
                    type: 'bar',  // Use 'bar' for a stacked chart
                    data: {
                        labels: labelsAuditProgramNameEmea,  // Correct labels
                        datasets: 
                        [
                            {
                                label: 'EMEA',
                                data: datasetsEmea,  
                                backgroundColor: "#A5A5A5" 
                            },
                            {
                                label: 'CHINA',
                                data: datasetsChina,  
                                backgroundColor: "#ED7F30" 
                            },
                            {
                                label: 'S Asia',
                                data: datasetsSasia,  
                                backgroundColor: "#FFC100" 
                            },
                            {
                                label: 'SE Asia',
                                data: datasetsSEasia,  
                                backgroundColor: "#5D9AD6" 
                            },
                            {
                                label: 'AMERICAS',
                                data: datasetsAmericas,  
                                backgroundColor: "#4374C3" 
                            },
                            {
                                label: 'Turkey',
                                data: datasetsTurkey,  
                                backgroundColor: "#72AA43" 
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        scales: {
                            x: {
                                stacked: true  // Enable stacking on the x-axis
                            },
                            y: {
                                stacked: true,
                                    ticks: {
                                        stepSize: 1,
                                        } // Enable stacking on the y-axis
                            }
                        }
                    }
                });
            },
            error: function(xhr, status, error) {
                console.error('AJAX Error:', status, error);
                console.log('Response:', xhr.responseText);
            }
        });
    });
});