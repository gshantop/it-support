<?php
require "header.php";
?>

<div class="admin-top">
    <div>
        <input type="text" id="search-input" placeholder="Meklēšana...">
        <button class="btn-sm" id="search-btn">Meklēt</button>
    </div>
    <div>
        <a class="btn-sm" id="new-btn">
            <i class="fa fa-plus"></i>
            Pievienot jaunu
        </a>
    </div>
    
</div>

<div class="admin-main">
    <table>
        <tr>
            <th>ID</th>
            <th>Vārds</th>
            <th>Uzvārds</th>
            <th>E-pasts</th>
            <th>Tālrunis</th>
            <th>Datums</th>
            <th>Statuss</th>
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
            <h2>Pieteikumi</h2>
            <form id="pieteikumuForma">
                <div class="form-elements">
                    <label>Vārds</label>
                    <input type="text" id="vards" required>
                    <label>Uzvārds</label>
                    <input type="text" id="uzvards" required>
                    <label>E-pasta adrese</label>
                    <input type="email" id="epasts" required>
                    <label>Tālruņa numurs</label>
                    <input type="tel" id="talrunis" pattern="[0-9]{8}" required>
                    <label>Problēma / veicamā uzdevuma apraksts</label>
                    <textarea id="apraksts" rows="4" required></textarea>
                    <label>Statuss:</label>
                    <select id="statuss">
                        <option value="Jauns">Jauns</option>
                        <option value="Atverts">Atvērts</option>
                        <option value="Gaida">Gaida</option>
                        <option value="Pabeigts">Pabeigts</option>
                    </select>
                    <input type="hidden" id="piet_ID">
                </div>

                <button type="submit" class="btn active"> Saglābāt </button>
            </form>
        </div>
    </div>

<script src="admin-script.js?v=0.1"></script>
</body>
</html> 