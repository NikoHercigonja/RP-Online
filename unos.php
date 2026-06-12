<?php
include 'head.php';
include 'header.php';
?>

<div class="form-box">

    <form enctype="multipart/form-data" action="skripta.php" method="POST">

        <div class="form-item">
            <label>Naslov vijesti</label>

            <input type="text"
                   name="title"
                   class="form-field-textual">
        </div>

        <div class="form-item">
            <label>Kratki sadržaj vijesti</label>

            <textarea name="about"
                      cols="30"
                      rows="10"
                      class="form-field-textual"></textarea>
        </div>

        <div class="form-item">
            <label>Sadržaj vijesti</label>

            <textarea name="content"
                      cols="30"
                      rows="15"
                      class="form-field-textual"></textarea>
        </div>

        <div class="form-item">
            <label>Slika</label>

            <input type="file"
                   name="pphoto">
        </div>

        <div class="form-item">
            <label>Kategorija</label>

            <select name="category"
                    class="form-field-textual">

                <option value="sport">Sport</option>
                <option value="politika">Politika</option>

            </select>
        </div>

        <div class="form-item">

            <label>
                Arhiviraj vijest?
            </label>

            <input type="checkbox"
                   name="archive">
        </div>

        <button type="submit">
            Objavi
        </button>

    </form>

</div>

<?php include 'footer.php'; ?>