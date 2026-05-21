<?php require "header.php"; ?>

<!-- CKEditor 5 – nav nepieciešama API atslēga -->
<script src="https://cdn.ckeditor.com/ckeditor5/41.4.2/classic/ckeditor.js"></script>

<div class="admin-top">
  <div>
    <input type="text" placeholder="Meklēšana...">
    <a class="btn-sm">Meklēt</a>
  </div>
  <div>
    <a class="btn-sm" id="new-btn">
      <i class="fa fa-plus"></i> Pievienot jaunu
    </a>
  </div>
</div>

<div class="admin-main">
  <table>
    <tr>
      <th>ID</th>
      <th>Virsraksts</th>
      <th>Attēls</th>
      <th>Autors</th>
      <th>Statuss</th>
      <th>Datums</th>
      <th></th>
    </tr>
    <tbody id="pieteikumi"></tbody>
  </table>
</div>

<!-- Add/Edit Modal -->
<div class="modal" id="modal-admin">
  <div class="modal-box modal-box--wide">
    <div class="close-modal" id="closeModalBtn">
      <i class="fa-solid fa-square-xmark"></i>
    </div>
    <h2 id="modalTitle">Pievienot aktualitāti</h2>
    <form id="pieteikumuForma" enctype="multipart/form-data">
      <div class="form-elements">

        <label>Virsraksts</label>
        <input type="text" id="virsraksts" required>

        <label>Īss apraksts</label>
        <input type="text" id="iss_apraksts" required>

        <label>Pilns apraksts</label>
        <!-- CKEditor 5 pievienojas šim elementam -->
        <div id="pilns_apraksts_editor"></div>

        <label>Titulbilde</span></label>
        <div class="file-upload-wrapper">
          <input type="file" id="attela_augsupielade" accept=".jpg,.jpeg,.png">
          <small class="file-hint">Atļautie formāti: JPG, PNG. Maksimālais izmērs: 2 MB.</small>
          <div id="imagePreviewWrap" style="display:none; margin-top:8px;">
            <img id="imagePreview" src="" alt="Priekšskatījums">
            <p id="currentImageLabel"></p>
          </div>
        </div>

        <label>Statuss</label>
        <select id="statuss">
          <option value="melnraksts">Melnraksts</option>
          <option value="publicets">Publicēts</option>
        </select>

        <input type="hidden" id="piet_ID">
      </div>

      <div id="formError" class="form-error" style="display:none;"></div>

      <button type="submit" class="btn active">
        Saglabāt
      </button>
    </form>
  </div>
</div>

<div class="modal" id="deleteModal">
  <div class="modal-box">
    <div class="icon">
      <i class="fa-solid fa-triangle-exclamation"></i>
    </div>
    <h3>Dzēst aktualitāti</h3>
    <p id="deleteMessage">Vai tiešām vēlies dzēst <span></span>?</p>
    <div class="modal-buttons">
      <button id="confirmDelete" class="btn">Jā, dzēst</button>
      <button id="cancelDelete" class="btn">Atcelt</button>
    </div>
  </div>
</div>

<script src="scripti/aktualitates-script.js?v=1.1"></script>
</body>
</html>