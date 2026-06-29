<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CV - Jean-Marius YAO</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- html2pdf (génération PDF) -->
    <style>
      :root {
        --primary-color: #2c3e50;
        --accent-color: #3498db;
        --text-color: #333;
        --light-text: #666;
        --bg-light: #f8f9fa;
        --sidebar-bg: #ffffff;
      }

      * {
        box-sizing: border-box;
        margin: 0;
        padding: 0;
      }

      body {
        font-family: 'Inter', sans-serif;
        background-color: #e0e0e0;
        color: var(--text-color);
        line-height: 1.5;
        -webkit-print-color-adjust: exact;
      }

      /* Format A4 */
      .cv-page {
        width: 210mm;
        height: 297mm;      /* IMPORTANT : pas min-height */
        overflow: hidden;   /* empêche débordement */
        margin: 0 auto;
        display: flex;
        box-shadow: none;
        transform: scale(0.97);
        transform-origin: top left;
        box-shadow: 0 0 5px rgba(0,0,0,0.2);
      }

      @media print {
        body { background: none; }
        .cv-page { margin: 0; box-shadow: none; width: 210mm; height: 297mm; }
        .no-print { display: none; }
      }

      /* Sidebar (Gauche) */
      .sidebar {
        width: 35%;
        background-color: var(--bg-light);
        border-right: 1px solid #eee;
        padding: 8px 15px;
        flex-direction: column;
      }

      .photo-container {
        width: 150px;
        height: 150px;
        margin: 0 auto 5px;
        border-radius: 10px;
        overflow: hidden;
        border: 2px solid white;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      }

      .photo-container img {
        width: 100%;
        height: 130%;
        object-fit: cover;
      }

      .section-title-side {
        font-size: 1.1rem;
        font-weight: 700;
        color: var(--primary-color);
        text-transform: uppercase;
        margin: 15px 0 10px;
        display: flex;
        align-items: center;
        border-bottom: 2px solid var(--accent-color);
          /* padding-bottom: 2px; */
      }

      .section-title-side i { 
        margin-right: 10px; 
        color: var(--accent-color); 
      }

      .contact-item {
        display: flex;
        align-items: center;
        margin-bottom: 5px;
        font-size: 0.85rem;
      }

      .contact-item i {
        width: 25px;
        color: var(--accent-color);
      }

      .skill-group { margin-bottom: 15px; }
      .skill-name { font-weight: 600; font-size: 0.9rem; display: block; margin-bottom: 5px; }
      .skill-tags { display: flex; flex-wrap: wrap; gap: 5px; }
      .tag {
        background: #e1e8ed;
        padding: 3px 8px;
        border-radius: 4px;
        font-size: 0.75rem;
        color: var(--primary-color);
        font-weight: 500;
      }

      /* Main Content (Droite) */
      .main-content {
        width: 65%;
        padding: 55px 12px;
      }

      header {
        margin-bottom: 30px;
      }

      h1 {
        font-size: 1.6rem;
        color: var(--primary-color);
        /* text-transform: uppercase; */
        letter-spacing: 1px;
        margin-bottom: 5px;
      }

      .job-title {
        font-size: 1.2rem;
        color: var(--accent-color);
        font-weight: 600;
        margin-bottom: 15px;
      }

      .profile-summary {
        font-size: 0.88rem;
        line-height: 1.3;
        color: var(--light-text);
        text-align: justify;
        margin-bottom: 15px;
        border-left: 3px solid var(--accent-color);
        padding-left: 15px;
      }

      .section-title {
        font-size: 1.3rem;
        font-weight: 700;
        color: var(--primary-color);
        margin-bottom: 12px;
        display: flex;
        align-items: center;
        text-decoration: underline
      }

      .experience-item {
        margin-bottom: 30px;
        position: relative;
      }

      .exp-header {
        display: flex;
        justify-content: space-between;
        align-items: baseline;
        margin-bottom: 8px;
      }

      .exp-role { 
      width: 50%;
      font-weight: 700; 
      font-size: 1.05rem; 
      color: var(--primary-color); 
      }
      .exp-company { font-weight: 600; color: var(--accent-color); }
      .exp-date { font-size: 0.85rem; color: #888; font-weight: 500; }

      .exp-list {
        list-style: none;
        padding-left: 15px;
      }

      .exp-list li {
        font-size: 0.9rem;
        margin-bottom: 5px;
        position: relative;
      }

      .exp-list li::before {
        content: "•";
        color: var(--accent-color);
        font-weight: bold;
        position: absolute;
        left: -15px;
      }

      .education-item {
        margin-bottom: 10px; 
      }
      .edu-title { 
        font-weight: 700; 
        font-size: 0.9rem; 
      }
      .edu-school { 
        font-size: 0.85rem; 
        color: var(--light-text); 
      }

      .btn-download {
        position: fixed;
        bottom: 20px;
        right: 20px;
        background: #27ae60;
        border: none;
        color: white;
        padding: 10px 20px;
        border-radius: 50px;
        text-decoration: none;
        font-weight: bold;
        box-shadow: 0 4px 10px rgba(0,0,0,0.3);
        z-index: 100;
      }
    </style>
</head>
<body>
    <div class="cv-page" id="imprim">

      <table>
        <tbody>
          <tr>
            <!-- BARRE LATERALE -->
            <td class="sidebar">
              <div class="photo-container">
                <img src="{{ public_path('image.png') }}" alt="slug" style="background: #2c3e50">
              </div>

              <section>
                <h2 class="section-title-side">
                  <img src="{{ public_path('user.png') }}">
                  Contact</h2>
                <div class="contact-item">
                  <table style="width: 100%">
                    <tr>
                      <td style="width: 10%; text-align:center">
                        <img src="{{ public_path('map.png') }}">
                      </td>
                      <td><span>Abidjan, CI</span></td>
                    </tr>
                  </table>
                </div>
                <div class="contact-item">
                  <table style="width: 100%">
                    <tr>
                      <td style="width: 10%; text-align:center">
                        <img src="{{ public_path('phon.png') }}">
                      </td>
                      <td><span>+225 07 58 91 51 53</span></td>
                    </tr>
                  </table>
                </div>
                <div class="contact-item">
                  <table style="width: 100%">
                    <tr>
                      <td style="width: 10%; text-align:center; padding-top: 10px">
                        <img src="{{ public_path('address.png') }}">
                      </td>
                      <td><span>yamdev26@gmail.com</span></td>
                    </tr>
                  </table>
                </div>
                <div class="contact-item">
                  <table style="width: 100%">
                    <tr>
                      <td style="width: 10%; text-align:center">
                        <img src="{{ public_path('gith.png') }}"> 
                      </td>
                      <td><span>github.com/yamdev26</span></td>
                    </tr>
                  </table>
                </div>
              </section>

              <section>
                <h2 class="section-title-side">
                  <img src="{{ public_path('param.png') }}" alt="slug"> Compétences
                </h2>
                
                <div class="skill-group">
                  <span class="skill-name">Backend</span>
                  <div class="skill-tags">
                    <span class="tag">PHP</span> <span class="tag">Laravel</span> 
                    <span class="tag">REST API</span> <span class="tag">Authentification JWT/Sanctum</span>
                  </div>
                </div>

                <div class="skill-group">
                  <span class="skill-name">Mobile</span>
                  <div class="skill-tags">
                    <span class="tag">Dart</span> <span class="tag">Flutter</span> <span class="tag">Consommation d'API REST</span>
                  </div>
                </div>

                <div class="skill-group">
                  <span class="skill-name">Base de données</span>
                  <div class="skill-tags">
                    <span class="tag">MySQL</span> <span class="tag">PostgreSQL</span>
                  </div>
                </div>

                <div class="skill-group">
                  <span class="skill-name">Autres</span>
                  <div class="skill-tags">
                    <span class="tag">ReactJS</span> <span class="tag">Postman</span> 
                    <span class="tag">HTML</span> <span class="tag">CSS / Bootstrap</span>
                    <span class="tag">Git / GitHub</span> <span class="tag">Docker</span>
                    <span class="tag">JavaScript / JQuery</span>
                  </div>
                </div>
              </section>

              <section>
                <h2 class="section-title-side">
                    <img src="{{ public_path('format.png') }}" alt="slug"> Formation
                  </h2>
                <div class="education-item">
                  <div class="edu-title">Licence - Dév. d'Application & E-Service</div>
                  <div class="edu-school">UVCI</div>
                </div>
                <div class="education-item">
                  <div class="edu-title">BTS - Informatique Dév. d'Application</div>
                  <div class="edu-school">EIT - NTIC</div>
                </div>
              </section>

              <section>
                <h2 class="section-title-side">
                  <img src="{{ public_path('lange.png') }}" alt="slug"> Langues
                </h2>
                <div class="contact-item">
                  <img src="{{ public_path('info.png') }}" alt="slug">
                  <span>Français bon niveau</span>
                </div>
                <div class="contact-item">
                  <img src="{{ public_path('info.png') }}" alt="slug">
                  <span>Anglais technique</span>
                </div>
              </section>
            </td>

            <!-- CONTENU PRINCIPAL -->
            <td class="main-content">
                <header>
                    <h1>Jean-Marius YAO</h1>
                    <p class="job-title">Développeur Full Stack PHP/Laravel & Mobile Flutter</p>
                    <div class="profile-summary">
                        Développeur Full Stack avec plus de 4 ans d'expérience dans la conception et le développement d'applications Web et Mobiles. 
                        Spécialisé dans PHP, Laravel, MySQL et Flutter, je conçois des solutions performantes, évolutives et sécurisées adaptées aux besoins métiers.
                        
                        <p>J'interviens sur toutes les étapes d'un projet, de l'analyse des besoins jusqu'au déploiement en production.</p>
                    </div>
                </header>

                <section>
                    <h2 class="section-title">Expériences Professionnelles</h2>

                    <div class="experience-item">
                        <div class="exp-header">
                            <table style="width: 100%">
                              <tr>
                                <td class="exp-role">Développeur Full Stack</td>
                                <td></td>
                                <td class="exp-date" style="text-align: right">Août 2024 - Présent</td>
                              </tr>
                            </table>
                        </div>
                        <div class="exp-company">EDUCAS</div>
                        <ul class="exp-list">
                            <li>Conception et développement d'applications web et mobiles (sécurité & performance).</li>
                            <li>Définition et mise en œuvre d'architectures Cloud et DevOps pour l'optimisation des déploiements.</li>
                            <li>Rédaction de spécifications technico-fonctionnelles pour les projets clients.</li>
                            <li>Veille technologique active sur les tendances émergentes du développement.</li>
                        </ul>
                    </div>

                    <div class="experience-item">
                        <div class="exp-header">
                          <table style="width: 100%">
                            <tr>
                              <td class="exp-role">Développeur Full Stack</td>
                              <td></td>
                              <td class="exp-date" style="text-align: right">Mars 2023 - Juil. 2024</td>
                            </tr>
                          </table>
                        </div>
                        <div class="exp-company">GENESTARTECHNOLOGIES</div>
                        <ul class="exp-list">
                            <li>Développement d'applications complexes avec React, Laravel, Flutter et Dart.</li>
                            <li>Optimisation du code source pour améliorer la vitesse et la sécurité applicative.</li>
                            <li>Implémentation d'API RESTful et intégration de services tiers via Laravel.</li>
                        </ul>
                    </div>

                    <div class="experience-item">
                        <div class="exp-header">
                          <table style="width: 100%">
                            <tr>
                              <td class="exp-role">Développeur Full Stack</td>
                              <td></td>
                              <td class="exp-date" style="text-align: right">Déc. 2019 - Mars 2022</td>
                            </tr>
                          </table>
                        </div>
                        <div class="exp-company">NGSER</div>
                        <ul class="exp-list">
                            <li>Développement de solutions back-end robustes en environnement PHP.</li>
                            <li>Rédaction d'une documentation technique exhaustive pour faciliter la maintenance.</li>
                            <li>Intégration de services externes et développement d'APIs spécifiques.</li>
                        </ul>
                    </div>
                </section>
            </td>
        </tr>
        </tbody>
      </table>
    </div>
</body>
</html>