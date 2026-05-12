<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        Creative CV Portfolio
    </title>

    <!-- GOOGLE FONT -->

    <link
        rel="preconnect"
        href="https://fonts.googleapis.com"
    >

    <link
        rel="preconnect"
        href="https://fonts.gstatic.com"
        crossorigin
    >

    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap"
        rel="stylesheet"
    >

    <!-- FONT AWESOME -->

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
    >

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:'Poppins',sans-serif;
            scroll-behavior:smooth;
        }

        body{

            background:
            linear-gradient(
                135deg,
                #eef4ff,
                #ffffff
            );

            overflow-x:hidden;

            min-height:100vh;

            color:#222;

            position:relative;
        }

        /* GRID BACKGROUND */

        .grid-bg{

            position:fixed;

            inset:0;

            background-image:

            linear-gradient(
                rgba(0,0,0,0.04) 1px,
                transparent 1px
            ),

            linear-gradient(
                90deg,
                rgba(0,0,0,0.04) 1px,
                transparent 1px
            );

            background-size:45px 45px;

            z-index:-5;
        }

        /* GLOW */

        .glow{

            position:fixed;

            border-radius:50%;

            filter:blur(120px);

            z-index:-4;

            opacity:0.5;

            animation:
            glowMove 10s ease-in-out infinite;
        }

        .glow1{

            width:350px;
            height:350px;

            background:#005bea;

            top:-100px;
            left:-100px;
        }

        .glow2{

            width:300px;
            height:300px;

            background:#7ab2ff;

            right:-100px;
            bottom:-100px;

            animation-delay:3s;
        }

        @keyframes glowMove{

            0%{
                transform:translateY(0);
            }

            50%{
                transform:translateY(-40px);
            }

            100%{
                transform:translateY(0);
            }
        }

        /* FLOATING PARTICLES */

        .particles span{

            position:absolute;

            display:block;

            border-radius:50%;

            background:
            rgba(0,91,234,0.1);

            animation:
            particle 18s linear infinite;

            bottom:-150px;
        }

        .particles span:nth-child(1){

            left:10%;

            width:25px;
            height:25px;
        }

        .particles span:nth-child(2){

            left:30%;

            width:40px;
            height:40px;

            animation-duration:12s;
        }

        .particles span:nth-child(3){

            left:55%;

            width:18px;
            height:18px;

            animation-duration:20s;
        }

        .particles span:nth-child(4){

            left:75%;

            width:30px;
            height:30px;

            animation-duration:16s;
        }

        .particles span:nth-child(5){

            left:90%;

            width:45px;
            height:45px;

            animation-duration:22s;
        }

        @keyframes particle{

            0%{

                transform:
                translateY(0)
                rotate(0deg);

                opacity:0;
            }

            10%{
                opacity:1;
            }

            100%{

                transform:
                translateY(-1200px)
                rotate(720deg);

                opacity:0;
            }
        }

        /* CURSOR */

        .cursor{

            width:28px;
            height:28px;

            border-radius:50%;

            background:
            rgba(0,91,234,0.25);

            position:fixed;

            pointer-events:none;

            z-index:9999;

            transform:
            translate(-50%,-50%);

            backdrop-filter:blur(5px);

            box-shadow:
            0 0 30px #005bea;
        }

        /* CONTAINER */

        .container{

            width:92%;

            max-width:1450px;

            margin:40px auto;
        }

        /* HERO */

        .hero{

            display:grid;

            grid-template-columns:
            340px 1fr;

            gap:50px;

            align-items:center;

            margin-bottom:40px;
        }

        .photo-box{

            position:relative;

            background:
            linear-gradient(
                145deg,
                #005bea,
                #5a9cff
            );

            border-radius:35px;

            padding:20px;

            overflow:hidden;

            box-shadow:
            0 20px 45px rgba(0,0,0,0.15);

            transition:0.3s;
        }

        .photo-box:hover{

            transform:
            rotateY(-6deg)
            rotateX(4deg);
        }

        .photo-box::before{

            content:'';

            position:absolute;

            inset:15px;

            border:
            2px solid rgba(255,255,255,0.2);

            border-radius:25px;
        }

        .character{

            width:100%;

            position:relative;

            z-index:2;

            filter:
            drop-shadow(
                0 20px 35px rgba(0,0,0,0.25)
            );

            transition:0.12s linear;
        }

        .hero-right{

            position:relative;
        }

        /* SOFTWARE */

        .software{

            position:absolute;

            top:0;
            right:0;

            display:flex;

            gap:15px;
        }

        .soft{

            width:65px;
            height:65px;

            border-radius:18px;

            background:#111;

            color:white;

            display:flex;

            align-items:center;
            justify-content:center;

            font-size:28px;

            font-weight:800;

            box-shadow:
            0 10px 20px rgba(0,0,0,0.15);
        }

        .hero-right h1{

            font-size:78px;

            line-height:1;

            margin-bottom:20px;
        }

        .blue{
            color:#005bea;
        }

        .typing{

            border-right:4px solid #005bea;

            white-space:nowrap;

            overflow:hidden;

            width:0;

            animation:
            typing 3s steps(20,end) forwards,
            blink 0.7s infinite;
        }

        @keyframes typing{

            from{
                width:0;
            }

            to{
                width:100%;
            }
        }

        @keyframes blink{

            50%{
                border-color:transparent;
            }
        }

        .contact{

            display:flex;

            flex-wrap:wrap;

            gap:25px;

            margin-bottom:25px;

            font-size:18px;

            color:#555;
        }

        .contact div{

            display:flex;

            align-items:center;

            gap:10px;
        }

        .description{

            font-size:23px;

            line-height:1.9;

            color:#444;

            max-width:95%;
        }

        /* GRID SECTION */

        .grid{

            display:grid;

            grid-template-columns:1fr 1fr;

            gap:30px;
        }

        .card{

            background:
            rgba(255,255,255,0.45);

            backdrop-filter:blur(12px);

            border-radius:30px;

            padding:35px;

            box-shadow:
            0 10px 35px rgba(0,0,0,0.08);

            position:relative;

            overflow:hidden;

            transition:0.3s;
        }

        .card:hover{

            transform:
            translateY(-10px);
        }

        .card::before{

            content:'';

            position:absolute;

            inset:0;

            padding:2px;

            border-radius:30px;

            background:
            linear-gradient(
                135deg,
                #005bea,
                transparent,
                #7ab2ff
            );

            -webkit-mask:
            linear-gradient(#fff 0 0) content-box,
            linear-gradient(#fff 0 0);

            -webkit-mask-composite:xor;
        }

        .card-header{

            display:flex;

            align-items:center;

            gap:18px;

            margin-bottom:30px;
        }

        .icon-box{

            width:70px;
            height:70px;

            border-radius:18px;

            background:
            linear-gradient(
                145deg,
                #005bea,
                #5a9cff
            );

            color:white;

            display:flex;

            align-items:center;
            justify-content:center;

            font-size:28px;
        }

        .card-header h2{

            font-size:38px;
        }

        /* TIMELINE */

        .timeline{

            position:relative;

            padding-left:35px;
        }

        .timeline::before{

            content:'';

            position:absolute;

            left:8px;
            top:0;
            bottom:0;

            width:2px;

            background:#d6d6d6;
        }

        .item{

            position:relative;

            margin-bottom:35px;
        }

        .item::before{

            content:'';

            position:absolute;

            width:16px;
            height:16px;

            border-radius:50%;

            background:#005bea;

            left:-34px;
            top:8px;
        }

        .year{

            font-size:18px;

            font-weight:800;

            color:#005bea;

            margin-bottom:10px;
        }

        .title{

            font-size:30px;

            font-weight:800;

            margin-bottom:10px;
        }

        .text{

            font-size:19px;

            line-height:1.8;

            color:#555;
        }

        ul{

            padding-left:20px;
        }

        ul li{

            margin-bottom:12px;

            font-size:18px;

            line-height:1.8;
        }

        /* FOOTER */

        .footer{

            margin-top:35px;

            background:
            linear-gradient(
                135deg,
                #003db7,
                #2970ff
            );

            border-radius:35px;

            padding:45px;

            display:flex;

            justify-content:space-between;

            align-items:center;

            overflow:hidden;

            position:relative;

            color:white;
        }

        .footer::before{

            content:'';

            position:absolute;

            width:300px;
            height:300px;

            border:
            1px solid rgba(255,255,255,0.2);

            border-radius:50%;

            right:-100px;
            top:-100px;
        }

        .footer-left{

            display:flex;

            align-items:center;

            gap:25px;

            z-index:2;
        }

        .telegram{

            width:90px;
            height:90px;

            border-radius:25px;

            border:
            1px solid rgba(255,255,255,0.3);

            display:flex;

            align-items:center;
            justify-content:center;

            font-size:40px;
        }

        .footer-left h2{

            font-size:68px;

            line-height:1;
        }

        .footer-right{

            max-width:500px;

            font-size:22px;

            line-height:1.8;

            z-index:2;
        }

        /* RESPONSIVE */

        @media(max-width:1100px){

            .hero{
                grid-template-columns:1fr;
            }

            .grid{
                grid-template-columns:1fr;
            }

            .footer{
                flex-direction:column;
                gap:30px;
                text-align:center;
            }

            .hero-right h1{
                font-size:50px;
            }

            .software{
                position:static;
                margin-bottom:20px;
            }

        }

    </style>

</head>

<body>

<!-- BACKGROUND -->

<div class="grid-bg"></div>

<div class="glow glow1"></div>
<div class="glow glow2"></div>

<div class="particles">

    <span></span>
    <span></span>
    <span></span>
    <span></span>
    <span></span>

</div>

<!-- CURSOR -->

<div class="cursor" id="cursor"></div>

<div class="container">

    <!-- HERO -->

    <div class="hero">

        <div class="photo-box">

            <img
                src="{{ asset('foto-3d.png') }}"
                class="character"
                id="character"
            >

        </div>

        <div class="hero-right">

            <div class="software">

                <div class="soft">
                    Ps
                </div>

                <div class="soft">
                    Pr
                </div>

                <div class="soft">
                    Ai
                </div>

            </div>

            <h1>

                MUHAMMAD
                <br>

                <span class="blue typing">
                    NABILA ILHAM
                </span>

            </h1>

            <div class="contact">

                <div>
                    <i class="fa-solid fa-phone"></i>
                    +62 822 3038 5701
                </div>

                <div>
                    <i class="fa-solid fa-envelope"></i>
                    muhammadnabilailham@gmail.com
                </div>

                <div>
                    <i class="fa-solid fa-location-dot"></i>
                    Gresik, Jawa Timur
                </div>

            </div>

            <div class="description">

                Saya merupakan mahasiswa Multimedia Broadcasting
                Politeknik Elektronika Negeri Surabaya
                yang fokus pada dokumentasi foto/video,
                desain konten,
                visual branding,
                dan storytelling media kreatif.

                Berpengalaman dalam event kampus,
                digital marketing,
                editing visual,
                dan produksi media kreatif organisasi.

            </div>

        </div>

    </div>

    <!-- CONTENT -->

    <div class="grid">

        <!-- PENDIDIKAN -->

        <div class="card">

            <div class="card-header">

                <div class="icon-box">
                    <i class="fa-solid fa-graduation-cap"></i>
                </div>

                <h2>
                    PENDIDIKAN
                </h2>

            </div>

            <div class="timeline">

                <div class="item">

                    <div class="year">
                        2023 - 2024
                    </div>

                    <div class="title">
                        SMK UMAR MAS'UD
                    </div>

                    <div class="text">
                        Teknik Komputer dan Jaringan
                    </div>

                </div>

                <div class="item">

                    <div class="year">
                        2024 - SEKARANG
                    </div>

                    <div class="title">
                        POLITEKNIK ELEKTRONIKA
                        NEGERI SURABAYA
                    </div>

                    <div class="text">
                        D3 Multimedia Broadcasting
                    </div>

                </div>

            </div>

        </div>

        <!-- PENGALAMAN -->

        <div class="card">

            <div class="card-header">

                <div class="icon-box">
                    <i class="fa-solid fa-briefcase"></i>
                </div>

                <h2>
                    PENGALAMAN
                </h2>

            </div>

            <div class="timeline">

                <div class="item">

                    <div class="year">
                        2023 - 2024
                    </div>

                    <div class="title">
                        DIGITAL MARKETING
                    </div>

                    <div class="text">

                        PT Indo Bismar Surabaya.
                        Membuat konten marketing,
                        publikasi media sosial,
                        dan branding digital perusahaan.

                    </div>

                </div>

                <div class="item">

                    <div class="year">
                        2024 - 2025
                    </div>

                    <div class="title">
                        DIVISI MEDFO CINEMASCOPE
                    </div>

                    <div class="text">

                        Dokumentasi event,
                        editing video,
                        produksi konten visual,
                        dan publikasi kegiatan kampus.

                    </div>

                </div>

                <div class="item">

                    <div class="year">
                        2025 - SEKARANG
                    </div>

                    <div class="title">
                        HIMA MMB PENS CREATIVE
                    </div>

                    <div class="text">

                        Desain media promosi,
                        visual branding,
                        dokumentasi,
                        dan produksi media kreatif organisasi.

                    </div>

                </div>

            </div>

        </div>

        <!-- SKILLS -->

        <div class="card">

            <div class="card-header">

                <div class="icon-box">
                    <i class="fa-solid fa-star"></i>
                </div>

                <h2>
                    SKILLS
                </h2>

            </div>

            <ul>

                <li>
                    Fotografi dan videografi dokumentasi
                </li>

                <li>
                    Adobe Photoshop dan Lightroom
                </li>

                <li>
                    Editing video dan color grading
                </li>

                <li>
                    Canva dan desain media sosial
                </li>

                <li>
                    Dokumentasi event kampus
                </li>

                <li>
                    Storytelling visual dan branding
                </li>

            </ul>

        </div>

        <!-- SOFTWARE -->

        <div class="card">

            <div class="card-header">

                <div class="icon-box">
                    <i class="fa-solid fa-laptop-code"></i>
                </div>

                <h2>
                    SOFTWARE
                </h2>

            </div>

            <ul>

                <li>
                    Adobe Photoshop
                </li>

                <li>
                    Adobe Premiere Pro
                </li>

                <li>
                    Adobe Lightroom
                </li>

                <li>
                    Canva
                </li>

                <li>
                    Microsoft Office
                </li>

                <li>
                    Trello & Notion
                </li>

            </ul>

        </div>

    </div>

    <!-- FOOTER -->

    <div class="footer">

        <div class="footer-left">

            <div class="telegram">
                <i class="fa-solid fa-paper-plane"></i>
            </div>

            <div>

                <span>
                    LET’S WORK
                </span>

                <h2>
                    TOGETHER!
                </h2>

            </div>

        </div>

        <div class="footer-right">

            Terbuka untuk peluang kolaborasi,
            project kreatif,
            dokumentasi event,
            produksi media multimedia,
            dan visual branding digital.

        </div>

    </div>

</div>

<script>

    /* CURSOR */

    const cursor =
    document.getElementById('cursor');

    document.addEventListener
    (
        'mousemove',

        (e)=>{

            cursor.style.left =
            e.clientX + 'px';

            cursor.style.top =
            e.clientY + 'px';
        }
    );

    /* CHARACTER */

    const character =
    document.getElementById('character');

    document.addEventListener
    (
        'mousemove',

        (e)=>{

            const x =
            (window.innerWidth / 2 - e.pageX) / 30;

            const y =
            (window.innerHeight / 2 - e.pageY) / 30;

            character.style.transform =
            `
            rotateY(${-x}deg)
            rotateX(${y}deg)
            translateY(-10px)
            scale(1.03)
            `;
        }
    );

</script>

</body>
</html>