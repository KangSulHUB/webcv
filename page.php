<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>page kelompok pwd</title>
    <style>
        body {
    background: linear-gradient(120deg, #e3f2fd 0%, #f4f6f8 100%);
    min-height: 100vh;
}

h3 {
    text-align: center;
}

td {
    font-size: 100rem;
    font-family: 'Times New Roman';
}

button {
    display: none;
}
/* Card Layout untuk User */
.user-cards {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 32px;
    max-width: 1200px;
    margin: 40px auto;
    padding: 0 16px;
}
.user-card {
    background: #fff;
    border-radius: 18px;
    box-shadow: 0 4px 24px rgba(0,0,0,0.10);
    text-align: center;
    padding: 32px 16px 24px 16px;
    transition: transform 0.2s, box-shadow 0.2s;
    position: relative;
}
.user-card:hover {
    transform: translateY(-8px) scale(1.03);
    box-shadow: 0 8px 32px rgba(25, 118, 210, 0.18);
}
.user-card img {
    width: 100px;
    height: 100px;
    object-fit: cover;
    border-radius: 50%;
    margin-bottom: 16px;
    border: 3px solid #e3f2fd;
}
.user-card h3 {
    font-size: 1.3rem;
    margin: 0 0 8px 0;
    color: #1976d2;
    font-family: 'Montserrat', Arial, sans-serif;
}
.user-card p {
    font-size: 1rem;
    color: #555;
    margin-bottom: 16px;
}
.cv-btn {
    display: inline-block;
    background: #1976d2;
    color: #fff;
    padding: 8px 24px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 600;
    font-size: 1rem;
    box-shadow: 0 2px 8px rgba(25, 118, 210, 0.10);
    transition: background 0.2s;
}
.cv-btn:hover {
    background: #1565c0;
}

div.sultan_cv {
    text-align: center;
    font-size: 2rem;
    font-family: 'Times New Roman'serif;
}

div.sultan_cv img {
    width: 30%;
    height: 50%;
    border-radius: 30px;
}

div.mela_cv {
    text-align: center;
    font-size: 2rem;
    font-family: 'Times New Roman'serif;
}

div.rizqi_cv {
    text-align: center;
    font-size: 2rem;
    font-family: 'Times New Roman'serif;
}

div.sahal_cv {
    text-align: center;
    font-size: 2rem;
    font-family: 'Times New Roman'serif;
}



div.mela_cv img {
    width: 20%;
    height: 50%;
    border-radius: 30px;
}

div.iwan_cv {
    text-align: center;
    font-size: 2rem;
    font-family: 'Times New Roman'serif;
}

div.iwan_cv img {
    width: 30%;
    height: 60%;
    border-radius: 30px;
}

div.rizqi_cv img {
    width: 30%;
    height: 60%;
    border-radius: 30px;
}

div.sahal_cv img {
    width: 30%;
    height: 60%;
    border-radius: 30px;
}
    </style>
</head>
<body>
    <div class="user-cards">
        <div class="user-card sultan_cv">
            <img src="sultan.jpg" alt="Sultan Maulana Prayoga">
            <h3>SULTAN MAULANA PRAYOGA</h3>
            <p>Mahasiswa Sistem Informasi</p>
            <a class="cv-btn" target="_blank" href="https://sulportfolio.wuaze.com/">Lihat CV</a>
        </div>
        <div class="user-card mela_cv">
            <img src="mela.jpg" alt="Yumela">
            <h3>YUMELA</h3>
            <p>Mahasiswa Sistem Informasi</p>
            <a class="cv-btn" target="_blank" href="https://yumela.infinityfreeapp.com/">Lihat CV</a>
        </div>
        <div class="user-card iwan_cv">
            <img src="iwan.jpg" alt="Ichwan Rizqi">
            <h3>ICHWAN RIZQI</h3>
            <p>Mahasiswa Sistem Informasi</p>
            <a class="cv-btn" target="_blank" href="http://ichwan1377.kesug.com">Lihat CV</a>
        </div>
        <div class="user-card rizqi_cv">
            <img src="rizqi.jpg" alt="Muhammad Rizqi Firmansyah">
            <h3>MUHAMMAD RIZQI FIRMANSYAH</h3>
            <p>Mahasiswa Sistem Informasi</p>
            <a class="cv-btn" target="_blank" href="https://rizqicv.wuaze.com/">Lihat CV</a>
        </div>
        <div class="user-card sahal_cv">
            <img src="sahal.jpg" alt="Muhammad Sahal Mahfudz">
            <h3>MUHAMMAD SAHAL MAHFUDZ</h3>
            <p>Mahasiswa Sistem Informasi</p>
            <a class="cv-btn" target="_blank" href="https://sahal.wuaze.com/?i=1">Lihat CV</a>
        </div>
    </div>
</body>
</html>