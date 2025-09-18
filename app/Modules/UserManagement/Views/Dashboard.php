<div class="container dashboard-section">
    <div class="row">
        <!-- Card 1: Event Statistics -->
        <div class="col-md-4">
        <div class="dashboard-box event-attendance">
                <a href="<?= base_url('Vcard') ?>" class="">
                    <i class="fa fa-calendar"></i>
                    <h4>QT-WB/Economical</h4>
                    <div class="events-scroll">
                        <!-- Add content inside if needed -->
                    </div>
                    </div>
                </a>
            </div>


        <!-- Card 2: Event Attendance -->
        <div class="col-md-4">
            <div class="dashboard-box event-attendance">
                 <a href="<?= base_url('StandardCard') ?>" class="">
                    <i class="fa fa-users"></i>
                    <h4>WB/Standard</h4>
                    <div class="events-scroll">
                        
                    </div>
                 </a>
            </div>
        </div>
        
                <div class="col-md-4">
            <div class="dashboard-box event-attendance">
                 <a href="<?= base_url('RealEstate') ?>" class="">
                    <i class="fa fa-users"></i>
                    <h4>Real Estate</h4>
                    <div class="events-scroll">
                        
                    </div>
                 </a>
            </div>
        </div>

    
    </div>
</div>

<!-- Styles -->
<style>
    /* Dashboard Styling */
    .dashboard-section {
        margin-top: 20px;
    }

    .dashboard-box {
        border: 1px solid #ddd;
        padding: 20px;
        border-radius: 5px;
        margin-bottom: 20px;
        background-color: #f7f7f7;
        text-align: center;
    }

    .dashboard-box h4 {
        margin-top: 0;
    }

    .dashboard-box .fa {
        font-size: 50px;
        margin-bottom: 10px;
    }

    .event-registration {
        background-color: #dff0d8;
        color: #3c763d;
    }

    .event-attendance {
        background-color: #d9edf7;
        color: #31708f;
    }

    .absenteeism-statistics {
        background-color: #f2dede;
        color: #a94442;
    }

    .events-scroll {
        max-height: 400px;
        overflow-y: auto;
        padding: 10px;
    }

    .event-chart {
        margin-bottom: 20px;
    }

    .event-chart h5 {
        margin-bottom: 10px;
        text-align: center;
    }
    .row{
        margin-right: 10%;
        margin-left: 17%;
    }
</style>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Example JavaScript for populating the charts
    document.addEventListener('DOMContentLoaded', function () {
        const eventData = [10, 20, 30]; // Example event data

        // Event Statistics Chart
        const ctxEventChart1 = document.getElementById('eventChart1').getContext('2d');
        new Chart(ctxEventChart1, {
            type: 'bar',
            data: {
                labels: ['Registered', 'Attended', 'Max Participants'],
                datasets: [{
                    label: 'Event 1',
                    data: eventData,
                    backgroundColor: ['rgba(54, 162, 235, 0.2)', 'rgba(75, 192, 192, 0.2)', 'rgba(255, 99, 132, 0.2)'],
                    borderColor: ['rgba(54, 162, 235, 1)', 'rgba(75, 192, 192, 1)', 'rgba(255, 99, 132, 1)'],
                    borderWidth: 1
                }]
            },
            options: {
                scales: {
                    y: { beginAtZero: true }
                }
            }
        });

        // Additional charts (repeat for other charts like Attendance and Absenteeism)
    });
</script>
