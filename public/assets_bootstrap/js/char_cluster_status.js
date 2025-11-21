$(document).ready(function() {
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content') // Ensure correct CSRF token usage
        }
    });

    let chart1; // Declare the chart variable outside the function
    let chart2; // Declare the chart variable outside the function

    $('#filter').click(function() {
        let start_date = $('#start_date').val();
        let end_date = $('#end_date').val();

        $.ajax({
            url: '/get-cluster/' + start_date + '/' + end_date,
            type: 'post',
            dataType: 'json',
            success: function(response) {

                const data1_fte = response.totalAuditorsFTE;
                const data1_freelance = response.totalAuditorsFreelance;
                
                const ctx1 = document.getElementById('myChart1').getContext('2d');

                // Destroy the existing chart if it exists
                if (chart1) {
                    chart1.destroy();
                }
                
                // Create a new stacked bar chart using Chart.js
                chart1 = new Chart(ctx1, {
                    type: 'bar',  // Use 'bar' for a stacked chart
                    data: {
                        labels: ['Total'],  // Correct labels
                        datasets: [
                            {
                                label: 'FTE',
                                data: [data1_fte],  // FTE data
                                backgroundColor: "#F7822E"  // FTE color
                            },
                            {
                                label: 'Freelance',
                                data: [data1_freelance],  // Freelance data
                                backgroundColor: "#21418C"  // Freelance color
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

                const labels2 = [];
                const dataCountsFTE2 = [];
                const dataCountsFreelance2 = [];

                $.each(response['totalAuditorsByCluster'],function(key,value){
                    labels2.push(value['name']); // Add the auditor name to labels
                    dataCountsFTE2.push(value['total_fte']); // Add the audit count to data
                    dataCountsFreelance2.push(value['total_freelance']); // Add the audit count to data
                });
                
                console.log("Names: ", labels2);
                console.log("Total FTE: ", dataCountsFTE2);
                console.log("Total Freelance: ", dataCountsFreelance2);

                const ctx2 = document.getElementById('myChart2').getContext('2d');

                // Destroy the existing chart if it exists
                if (chart2) {
                    chart2.destroy();
                }


                // Create a new stacked bar chart using Chart.js
                chart2 = new Chart(ctx2, {
                    type: 'bar',  // Use 'bar' for a stacked chart
                    data: {
                        labels: labels2,  // Correct labels
                        datasets: [
                            {
                                label: 'FTE',
                                data: dataCountsFTE2,  // FTE data
                                backgroundColor: "#F7822E"  // FTE color
                            },
                            {
                                label: 'Freelance',
                                data: dataCountsFreelance2,  // Freelance data
                                backgroundColor: "#21418C"  // Freelance color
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