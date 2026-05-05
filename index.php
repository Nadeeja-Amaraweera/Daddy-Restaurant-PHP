<?php
include("header.php");
?>
<!-- <h1 style="color:white">
    <?php if (isset($_SESSION["uid"])) {
        echo "Welcome " . $_SESSION['name'];
    } else {
        echo "Welcome Freshly Baked";
    } ?>
</h1> -->
<?php
if (isset($_GET["error"])) {
    if ($_GET["error"] == "invalid3") { ?>
        <script>
            alert("Incorrect Name or Password");
        </script>
    <?php }

    if ($_GET["error"] == "invalidpass") { ?>
        <script>
            alert("Invalied Password");
        </script>

    <?php }
    if ($_GET["error"] == "invalidname") { ?>
        <script>
            alert("Enter Name");
        </script>

    <?php }
    if ($_GET["error"] == "invalidemail") { ?>
        <script>
            alert("Enter Email");
        </script>

    <?php }
    if ($_GET["error"] == "inavaliedpassword") { ?>
        <script>
            alert("Enter Password");
        </script>

    <?php }
    if ($_GET["error"] == "incorrectcpassword") { ?>
        <script>
            alert("Incorrect Confirm Password");
        </script>

    <?php }
    if ($_GET["error"] == "emailmatch") { ?>
        <script>
            alert("Use Valied Email");
        </script>

    <?php }
    if ($_GET["error"] == "passwordmatch") { ?>
        <script>
            alert("Use Storang Password");
        </script>

    <?php }
    if ($_GET["error"] == "userhave") { ?>
        <script>
            alert("User is Allready Have");
        </script>

<?php }
}
?>
<!DOCTYPE html>
<html>

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Karma">
    <style>
        body {

            background-color: black;
            color: white;
        }

        section {
            background: linear-gradient(rgb(0, 0, 0), rgb(32, 32, 32));
        }
    </style>
</head>

<body>

    <!-- !PAGE CONTENT! -->
    <div class="container-fuild">

        <!-- First Photo Grid
        <div class="w3-row-padding w3-padding-16 w3-center" id="food" style="justify-content: center;display:flex;flex-wrap:wrap">
            <div class="w3-quarter" style="min-width: 300px;">
                <img src="w3images/4.jpg" alt="Sandwich" style="width:100%;height:500px" class="w3fakeimg">
                <h3>The Perfect Sandwich, A Real NYC Classic</h3>
                <p>Just some random text, lorem ipsum text praesent tincidunt ipsum lipsum.</p>
            </div>
            <div class="w3-quarter" style="min-width: 300px;">
                <img src="w3images/6.jpg" alt="Steak" style="width:100%;height:500px" class="w3fakeimg">
                <h3>Let Me Tell You About This Steak</h3>
                <p>Once again, some random text to lorem lorem lorem lorem ipsum text praesent tincidunt ipsum lipsum.</p>
            </div>
            <div class="w3-quarter" style="min-width: 300px;">
                <img src="w3images/8.jpg" alt="Cherries" style="width:100%;height:500px" class="w3fakeimg">
                <h3>Cherries, interrupted</h3>
                <p>Lorem ipsum text praesent tincidunt ipsum lipsum.</p>
                <p>What else?</p>
            </div>
            <div class="w3-quarter" style="min-width: 300px;">
                <img src="w3images/3.jpg" alt="Pasta and Wine" style="width:100%;height:500px" class="w3fakeimg">
                <h3>Once Again, Robust Wine and Vegetable Pasta</h3>
                <p>Lorem ipsum text praesent tincidunt ipsum lipsum.</p>
            </div>
        </div> -->

        <!-- Second Photo Grid
        <div class="w3-row-padding w3-padding-16 w3-center" style="justify-content: center;display:flex;flex-wrap:wrap">
            <div class="w3-quarter" style="min-width:300px">
                <img src="w3images/5.jpg" alt="Popsicle" style="width:100%;height:500px" class="w3fakeimg">
                <h3>All I Need Is a Popsicle</h3>
                <p>Lorem ipsum text praesent tincidunt ipsum lipsum.</p>
            </div>
            <div class="w3-quarter" style="min-width:300px">
                <img src="w3images/2.jpg" alt="Salmon" style="width:100%;height:500px" class="w3fakeimg">
                <h3>Salmon For Your Skin</h3>
                <p>Once again, some random text to lorem lorem lorem lorem ipsum text praesent tincidunt ipsum lipsum.</p>
            </div>
            <div class="w3-quarter" style="min-width:300px">
                <img src="w3images/7.jpg" alt="Sandwich" style="width:100%;height:500px" class="w3fakeimg">
                <h3>The Perfect Sandwich, A Real Classic</h3>
                <p>Just some random text, lorem ipsum text praesent tincidunt ipsum lipsum.</p>
            </div>
            <div class="w3-quarter" style="min-width:300px">
                <img src="w3images/1.jpg" alt="Croissant" style="width:100%;height:500px" class="w3fakeimg">
                <h3>Le French</h3>
                <p>Lorem lorem lorem lorem ipsum text praesent tincidunt ipsum lipsum.</p>
            </div>
        </div> -->

        <section>
            <section>
                <div style="text-align:center">
                    <h2><b>Taste of </b><b style="color: tan;">ඩැඩී</b></h2>
                    <hr style="color: tan;height: 3px;width:30%;margin:auto"><br>
                </div>
            </section>
            <div class="">
                <img src="img/daddy menu.jpg" alt="" width="100%">
            </div>
        </section>

        <section>
            <hr id="location">

            <!-- About Section -->
            <div class="w3-container w3-padding w3-center">
                <h2><b style="color: tan;">Main Branch</b></h2>
                <hr style="color: tan;height: 3px;width:30%;margin:auto"><br>
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3967.553057577524!2d80.23096487483414!3d6.055878528421111!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ae17340fc37820d%3A0xbae00c0d600b7578!2sDaddy%20Chinese%20Foods!5e0!3m2!1sen!2slk!4v1750144928375!5m2!1sen!2slk" width="60%" height="300px" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>

                <div class="w3-padding-32">
                    <h4><b>Why Visit Us?</b></h4>
                    <h2><b style="color: tan;">Daddy Restaurant</b></h2>
                    <hr style="color: tan;height: 3px;width:30%;margin:auto"><br>
                    <p>නිදහසේ | අඩුවට | රසට 👉 කන්නයි - බොන්නයි ඕනෙ දේකට ගාල්ලෙ හොදම තැන ඩැඩී රෙස්ටුරන්ට් තමයි... උදේ 11 ඉදලා රාත්‍රී 12 වෙනකම් අපි විවෘතයි – ඒකෙන් කියන්නේ, ඔබේ ආහාර වේලට කවුරුත් අයෙකු නෙවෙයි! 🍽️☕<br>

                        ආයෙත් කියන්න ඕන, මේක සාමාන්‍ය රෙස්ටුරන්ට් එකක් නෙමෙයි – birthday party එකකට, office gathering එකකට, හෝ පවුලේ හැමෝම එක්ක එකම මේසෙට වාඩි වෙලා ආදරෙන් කන්න තැනක්. ආදරණීය සේවාවක්, හුඟාක් රසකෙරුණු කෑම වල variety එකක්, ලස්සනට සෙට් කරන කුටියක් – මේ හැමදේම Daddy Restaurant එකේ තියෙනවා. ❤️<br>

                        කාලෙකුට පසු යාළුවෙක් එක්ක එකවෙන්නද? පැය 1ක රෑ dinner එකක්ද? එහෙනම් අපේ අත්තනෝම තැනට එන්න – Galle town එකේම හදවතෙ!📍 Daddy Restaurant: ඔබේ රස බලන්න හොදම තැන!</p>
                </div>
            </div>
        </section>

        <section>
            <div id="about">

                <!-- About Section -->
                <div class="w3-container w3-padding-32 w3-center">
                    <h2><b style="color: tan;">A Journey That Begins with Taste</b></h2>
                    <hr style="color: tan;height: 3px;width:30%;margin:auto">
                    <br>

                    <img src="w3images/istockphoto.jpg" alt="Me" class="w3-image" style="display:block;margin:auto" width="800" height="533">

                    <div class="w3-padding-32">
                        <p>ආයුබෝවන් Daddy Restaurant එකට! අපිට හරිම ආසයි රසට කෑම හදන්න. ඒකයි අපේ ගමන පටන්ගත්තේ — ගෙදර හැදුවා වගේම උණුසුම්, රසවත් කෑමක් හදලා, කව්රුත් සතුටු වෙන්න. අපේ කෑම වට්ටෝරු වගේම, special item එකත්, හැම එකකම තියෙන්නෙ හොදම අමු ද්‍රව්‍ය, හොඳම රසය එන්න හදපු ආහාර.

                            අපි හිතනවා හොඳ කෑමක් හරහා මිතුරන් එක්ක එකට ජීවිතේ රස බලන්න පුළුවන් කියලා. ඉතිං, උදේක නියම breakfast එකක් ගන්නත්, යාළුවන් එක්ක lunch එකකටත්, family dinner එකක් ගන්නත් හෝ තමාටම little treat එකක් ගන්නත් Daddy Restaurant එක හැම විටම ඉන්නව! අපිට සතුටුයි ඔයා අපේ අතීතේ එක කොටසක් වෙලා.</p>
                    </div>
                </div>
            </div>
        </section>


        
        <!-- End page content -->
    </div>
</body>

</html>


<?php
include("footer.php");
?>