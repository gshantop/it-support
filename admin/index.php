<?php
require "header.php";
require "../database/db_config.php";


if(isset($_SESSION["lietotajvards_GSHT"])){
    $user = $_SESSION["lietotajvards_GSHT"];
    
    $sql = $savienojums->prepare("SELECT loma FROM IT_lietotaji WHERE lietotajvards = ?");
    $sql->bind_param("s", $user);
    $sql->execute();
    $result = $sql->get_result();
    
    if($row = $result->fetch_assoc()){
        $mana_loma = $row['loma'];
    }
}

$res1 = mysqli_query($savienojums, "SELECT COUNT(*) as skaits FROM it_pieteikumi WHERE status = 'Jauns'");
$jauni = mysqli_fetch_assoc($res1)['skaits'];

$res2 = mysqli_query($savienojums, "SELECT COUNT(*) as skaits FROM it_pieteikumi WHERE status = 'Atvērts'");
$atverti = mysqli_fetch_assoc($res2)['skaits'];


$res3 = mysqli_query($savienojums, "SELECT COUNT(*) as skaits FROM it_pieteikumi WHERE status = 'Gaida'");
$gaida = mysqli_fetch_assoc($res3)['skaits'];


$res4 = mysqli_query($savienojums, "SELECT COUNT(*) as skaits FROM it_pieteikumi");
$kopa = mysqli_fetch_assoc($res4)['skaits'];

?>


<section class="sakums">
    <div class="box-container">
        <div class="box1">
            <h2>Sveicināti, <?= $_SESSION["lietotajvards_GSHT"];?>!</h2>
            <p>Tava loma sistēmā: <?= htmlspecialchars($mana_loma); ?></p>
        </div>

        <div class="box">
            <i class="fa-solid fa-pen-to-square"></i>
            <h2><?= $jauni; ?></h2>
            <p>Jauni pieteikumi</p>
        </div>

        <div class="box">
            <i class="fa-solid fa-chalkboard-user"></i>
            <h2><?= $atverti; ?></h2>
            <p>Atvērti pieteikumi</p>
        </div>

        <div class="box">
            <i class="fa-solid fa-spinner"></i>
            <h2><?= $gaida; ?></h2>
            <p>Gaida pieteikumi</p>
        </div>

        <div class="box">
            <i class="fa-solid fa-list-check"></i>
            <h2><?= $kopa; ?></h2>
            <p>Kopā pieteikumi</p>
        </div>

        <div class="dashboard-container">
            <div class="dashboard-box">
                <div class="btn active">
                    <h2>JAUNĀKIE PIETEIKUMI</h2>
                </div>

                <table>
                    <tr>
                        <th>Vārds, Uzvārds</th>
                        <th>Datums</th>
                        <th>Statuss</th>
                    </tr>
                    <?php
                        $sql = $savienojums->prepare("SELECT * FROM it_pieteikumi ORDER BY pienakums_id  DESC LIMIT 7");
                        $sql->execute();
                        $preces = $sql->get_result();

                        while($prece = $preces->fetch_assoc()):
                    ?>

                    <tr>
                        <td><?= $prece['vards']?> <?= $prece['uzvards'];?></td>
                        <td><?= $prece['datums']; ?></td>
                        <td><?= $prece['status']; ?></td>
                    </tr>
                    <?php endwhile;?>
                </table>
            </div>

            <div class="dashboard-box">
                <div class="btn active">
                    <h2>PIETEIKUMU SKAITS</h2>
                </div>

                <div>
                    <?php

                        $data_points = [];
                        for ($i = 6; $i >= 0; $i--) {
                            $date = date('d.m.Y', strtotime("-$i days"));
                            $data_points[$date] = 0; 
                        }

                        $sql = $savienojums->prepare("SELECT 
                                DATE_FORMAT(datums, '%d.%m.%Y') as diena, 
                                COUNT(*) as skaits 
                            FROM it_pieteikumi 
                            WHERE datums >= CURDATE() - INTERVAL 6 DAY 
                            GROUP BY DATE(datums) 
                            ORDER BY DATE(datums) ASC");
                        $sql->execute();
                        $result = $sql->get_result();

                        while($row = $result->fetch_assoc()){
                            if(isset($data_points[$row['diena']])){
                                $data_points[$row['diena']] = $row['skaits'];
                            }
                        }

                        $dienas = array_keys($data_points);
                        $skaits = array_values($data_points);
                    ?>
                    <div>
                        <canvas id="pieteikumiChart"></canvas>
                    </div>
                    
                    <script>
                        const ctx = document.getElementById('pieteikumiChart').getContext('2d');
                        new Chart(ctx, {
                            type: 'line',
                            data: {
                                labels: <?php echo json_encode($dienas); ?>,
                            datasets: [{
                                data: <?php echo json_encode($skaits); ?>,
                                fill: true,
                                backgroundColor: '#e8907a',
                                borderColor: '#d95a3c',
                                borderWidth: 3,
                                tension: 0.4,
                                pointRadius: 6,
                                pointBackgroundColor: '#d95a3c',
                                pointBorderColor: '#FFF',
                                pointHoverRadius: 8.
                                }]
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: false,
                            plugins: {
                                legend: { display: false }
                            },
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    suggestedMax: 8,
                                    ticks: { stepSize: 2 }
                                },
                                x: {
                                    grid: { 
                                        display: false
                                    },
                                    border: {
                                        display: false
                                    }
                                }
                            }
                        }
                        });
                    </script>
                </div>
            </div>
            
        </div>
        

    </div>
</section>

</body>
</html> 