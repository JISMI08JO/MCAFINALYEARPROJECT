<div class="container dashboard-section">
    <div class="row">
        <!-- Card 1 -->
        <div class="col-md-4">
            <div class="dashboard-box event-attendance">
                <a href="<?= base_url('Vcard') ?>">
                    <i class="fa fa-calendar"></i>
                    <h4>QT-WB/Economical</h4>
                </a>
            </div>
        </div>

        <!-- Card 2 -->
        <div class="col-md-4">
            <div class="dashboard-box event-attendance">
                <a href="<?= base_url('StandardCard') ?>">
                    <i class="fa fa-users"></i>
                    <h4>WB/Standard</h4>
                </a>
            </div>
        </div>

        <!-- Card 3 -->
        <div class="col-md-4">
            <div class="dashboard-box event-attendance">
                <a href="<?= base_url('RealEstate') ?>">
                    <i class="fa fa-users"></i>
                    <h4>Real Estate</h4>
                </a>
            </div>
        </dinode -v
v>

    
    </div>
</div>

<!-- Styles -->
<style>
    /* Dashboard Styling */
    .dashboard-section {
        margin-top: 20px;
        padding: 20px;
    }

    .dashboard-box {
        border: 1px solid #ddd;
        padding: 30px 20px;
        border-radius: 5px;
        margin-bottom: 20px;
        background-color: #f7f7f7;
        text-align: center;
        transition: transform 0.2s;
    }

    .dashboard-box:hover {
        transform: translateY(-5px);
    }

    .dashboard-box a {
        text-decoration: none;
        color: inherit;
    }

    .dashboard-box h4 {
        margin: 15px 0 0 0;
        font-size: 18px;
    }

    .dashboard-box .fa {
        font-size: 40px;
    }

    .event-attendance {
        background-color: #d9edf7;
        color: #31708f;
    }

    .row {
        margin-right: 10%;
        margin-left: 17%;
        display: flex;
        justify-content: center;
    }
</style>


