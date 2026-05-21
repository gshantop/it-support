<?php
require "header.php";

if (!isset($_SESSION['lietotajvards_GSHT']) || $_SESSION['loma_GSHT'] !== 'Administrators') {
    header("Location: /2023/cecotkins/it-support-7471/admin/index.php");
    exit;
}
?>

<div class="admin-topp">
    <div>
        <a class="btn-smm" id="new-btn">
            <i class="fa fa-plus"></i>
            Pievienot jaunu
        </a>
    </div>
    
</div>

<div class="admin-main">
    <table>
        <tr>
            <th>ID</th>
            <th>Lietotājvārds</th>
            <th>Vārds</th>
            <th>Uzvārds</th>
            <th>E-pasts</th>
            <th>Loma</th>
            <th>Reģ. datums</th>
            <th> </th>
        </tr>
        <tbody id="pieteikumi"></tbody>
    </table>
</div>

<div class="modal" id="modal-admin">
        <div class="modal-box">
            <div class="close-modal" data-target="#modal-ticket">
                <i class="fa-solid fa-square-xmark"></i>
            </div>
            <h2>Lietotājs</h2>
            <form id="pieteikumuForma">
                <div class="form-elements">
                    <label>Lietotājvārds:</label>
                    <input type="text" id="lietotajvards" required>
                    <label>Vārds</label>
                    <input type="text" id="vards" required>
                    <label>Uzvārds</label>
                    <input type="text" id="uzvards" required>
                    <label>E-pasta adrese</label>
                    <input type="email" id="epasts" required>
                    <label>Loma:</label>
                    <select id="loma">
                        <option value="Administrators">Administrators</option>
                        <option value="Moderators">Moderators</option>
                    </select>
                    <label>Parole:</label>
                    <a type="button" class="btn active" id="showPassword">Izveidot jaunu paroli <i class="fa-solid fa-arrow-turn-down"></i></a>
                    <div class="password" style="display: none;">
                        <input type="password" id="parole" class="active" placeholder="Jaunā parole">
                    </div>
                    <input type="hidden" id="piet_ID">
                </div>

                <button type="submit" class="btn active a"> Saglābāt </button>
            </form>
        </div>
    </div>

    <div class="modal" id="deleteModal">
        <div class="modal-box">
            <div class="icon">
                <i class="fa-solid fa-triangle-exclamation"></i>
            </div>
            <h3>Dzēst lietotāja kontu</h3>
            <p id="deleteMessage">Vai tiešām vēlies dzēst lietotāja <span><?= $_SESSION["lietotajvards_GSHT"];?></span>kontu?</p>
            <div class="modal-buttons">
                <button id="confirmDelete" class="btn">Jā, dzēst</button>
                <button id="cancelDelete" class="btn">Atcelt</button>
            </div>
        </div>
    </div>

<script src="scripti/lietotaji-script.js?v=0.1" ></script>
</body>
</html> 