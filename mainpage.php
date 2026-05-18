<!DOCTYPE html>
<html lang="en">
    <head>
        <title>Slipstream Games</title>

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
        <link rel="stylesheet" href="style.css">
    </head>

    <body>
        <!--==========================================-->
        <!--Header Layout-->
        <!--==========================================-->
        <div id="layout-header" class="container-fluid">
            <div class="row border-bottom">
                <div class="col-4">
                    <h1>Slipstream Games</h1>
                </div>
                <div class="col-2"></div>
                <div class="col-1">
                    <h3>Studio</h3>
                </div>
                <div class="col-1">
                    <h3>Games</h3>
                </div>
                <div class="col-1">
                    <h3>Team</h3>
                </div>
                <div class="col-1">
                    <h3>Devlog</h3>
                </div>
<!--                different to make sure that I can tell the difference.
                    will change later but used to highlight the importance of this one-->
                <div class="col-2" style="text-align: center;color: blue;">
                    <h3>Contact Us</h3>
                </div>
            </div>
        </div>

        <!--==========================================-->
        <!--Home Layout-->
        <!--==========================================-->
        <div id="layout-home" class="container-fluid d-flex align-items-center content-section">
            <div class="row">
                <div class="col-8">
<!--                    TODO: use styles to place this in the center of the screen-->
                    <h1>Tagline for the company</h1>
                    <p>This tagline needs to be something catchy so people remember it</p>
                </div>
                <div class="col-4">
                    <p>this is where an image or image carousel will go perhaps</p>
                </div>
            </div>
        </div>

        <!--==========================================-->
        <!--Games Layout-->
        <!--==========================================-->
        <div id="layout-games" class="container-fluid d-flex align-items-center content-section">
            <div class="row">
                <h1>Our Game</h1>
            </div>
            <div class="row">
                <!--I am thinking cards here which house the info on the games that we have made
                    cards should be able to be clicked on and then bring to a more expanded view of the game-->
                <p>Games cards here</p>
            </div>
        </div>

        <!--==========================================-->
        <!--Studio Layout-->
        <!--==========================================-->
        <div id="layout-studio" class="container-fluid d-flex align-items-center content-section">
            <div class="row">
                <div class="col-4">
                    <p>this is where a team picture will go</p>
                </div>
                <div class="col-8">
                    <!--This should include just a small blurb about the team and why we are doing what we are doing-->
                    <h1>Something interesting to introduce the team</h1>
                    <p>a lot more info just going indepth on the details of the team and what kind of games we make. (the company's purpose/value mission)</p>

                </div>
            </div>
        </div>

        <!--==========================================-->
        <!--Team Layout-->
        <!--==========================================-->
        <div id="layout-team" class="container-fluid d-flex align-items-center content-section">
            <div class="row">
                <h1>Meet the Team</h1>
            </div>
            <div class="row">
                <div class="col-3">
                    <h3>person1</h3>
                    <p>Quick bio about this person. The person can write their own bio as I don't want to govern that</p>
                </div>
                <div class="col-3">
                    <h3>person2</h3>
                    <p>Quick bio about this person. The person can write their own bio as I don't want to govern that</p>
                </div>
                <div class="col-3">
                    <h3>person3</h3>
                    <p>Quick bio about this person. The person can write their own bio as I don't want to govern that</p>
                </div>
                <div class="col-3">
                    <h3>person4</h3>
                    <p>Quick bio about this person. The person can write their own bio as I don't want to govern that</p>
                </div>
            </div>
        </div>

        <!--==========================================-->
        <!--Devlog Layout-->
        <!--==========================================-->
        <div id="layout-devlog" class="container-fluid d-flex align-items-center content-section">
            <div class="row">
                <h1>Latest Devlog</h1>
            </div>
            <div class="row">
                <!--This will also be cards that will be vertical I think to contrast the previous section
                    cards should be the same as the games but then there should probably be a button underneath to view all log updates-->
                <p>Games cards here</p>
            </div>
        </div>

        <!--==========================================-->
        <!--Contact Layout-->
        <!--==========================================-->
        <div id="layout-contact" class="container-fluid d-flex align-items-center content-section">
            <div class="row">
                <div class="col">
                    <h1>Contact Us</h1>
                </div>
            </div>
            <div class="row">
<!--                this section should have a section where people find all of our socials easily.
                    might be better to put this in the footer, but I honestly don't know right now-->
                <p>email and socials here</p>
            </div>
        </div>

        <!--==========================================-->
        <!--Contact Layout-->
        <!--==========================================-->
        <div class="footer container-fluid d-flex align-items-center">
            <div class="row">
                <div class="col">
                    <h2>Slipstream Games</h2>
                </div>
<!--                more footer information like for navigation and quick links might have socials instead of contact section-->
            </div>
        </div>
    </body>
</html>