<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CV - Jean-Marius YAO</title>
    <!-- Police Google Fonts : Inter pour un look moderne -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <!-- Icônes FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <script src="https://cdn.jsdelivr.net/npm/html2pdf.js@0.10.1/dist/html2pdf.bundle.min.js"></script>
    <style>
        :root {
            --primary-color: #0f172a; /* Bleu nuit très foncé */
            --accent-color: #2563eb; /* Bleu royal vibrant */
            --text-color: #334155; /* Gris ardoise pour le texte */
            --light-bg: #f8fafc; /* Gris très clair pour le fond */
            --border-color: #e2e8f0;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Inter', sans-serif;
            line-height: 1.6;
            color: var(--text-color);
            background-color: #fff;
            font-size: 14px; /* Taille optimale pour A4 */
        }

        /* Container format A4 */
        .page {
            width: 210mm;
            min-height: 297mm;
            margin: 0px auto;
            background: white;
            padding: 10px 40px 10px 40px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }

        /* HEADER */
        header {
            display: flex;
            gap: 30px;
            margin-bottom: 30px;
            border-bottom: 2px solid var(--border-color);
            padding-bottom: 10px;
            align-items: center;
        }

        .photo-container {
            flex-shrink: 0;
        }

        .photo-container img {
            width: 130px;
            height: 160px;
            padding-top: 10px;
            object-fit: cover;
            border-radius: 10px; /* Rond parfait */
            border: 1px solid var(--border-color);
        }

        .header-info h1 {
            font-size: 20px;
            color: var(--primary-color);
            margin-bottom: 5px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .header-info h2 {
            font-size: 18px;
            color: var(--accent-color);
            font-weight: 600;
            margin-bottom: 15px;
        }

        .contact-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 8px 20px;
            font-size: 13px;
        }

        .contact-item {
            display: flex;
            align-items: center;
            gap: 8px;
            color: var(--text-color);
            text-decoration: none;
        }

        .contact-item i {
            color: var(--accent-color);
            width: 16px;
            text-align: center;
        }

        /* RESUME */
        .summary {
            margin-bottom: 30px;
            background-color: var(--light-bg);
            padding: 15px;
            border-left: 4px solid var(--accent-color);
            border-radius: 0 4px 4px 0;
        }

        /* SECTION TITLES */
        h3.section-title {
            font-size: 16px;
            color: var(--primary-color);
            text-transform: uppercase;
            border-bottom: 1px solid #cbd5e1;
            padding-bottom: 8px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        h3.section-title i {
            color: var(--accent-color);
        }

        /* EXPERIENCE */
        .experience-item {
            margin-bottom: 20px;
            position: relative;
            padding-left: 20px;
        }

        /* Ligne verticale pour la chronologie */
        .experience-item::before {
            content: '';
            position: absolute;
            left: 0;
            top: 5px;
            bottom: 0;
            width: 2px;
            background-color: var(--border-color);
        }

        .job-header {
            display: flex;
            justify-content: space-between;
            align-items: baseline;
            margin-bottom: 5px;
        }

        .job-title {
            font-weight: 700;
            font-size: 15px;
            color: var(--primary-color);
        }

        .company {
            color: var(--accent-color);
            font-weight: 600;
        }

        .date {
            font-size: 12px;
            color: #64748b;
            font-style: italic;
            background: var(--light-bg);
            padding: 2px 8px;
            border-radius: 12px;
        }

        ul.tasks {
            list-style: none;
            margin-top: 8px;
        }

        ul.tasks li {
            position: relative;
            padding-left: 15px;
            margin-bottom: 4px;
            font-size: 13.5px;
        }

        ul.tasks li::before {
            content: "•";
            color: var(--accent-color);
            font-weight: bold;
            position: absolute;
            left: 0;
        }

        /* SKILLS */
        .skills-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr); /* 2 colonnes */
            gap: 15px;
            margin-bottom: 30px;
        }

        .skill-category strong {
            display: block;
            color: var(--primary-color);
            margin-bottom: 5px;
            font-size: 14px;
        }

        .tags {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
        }

        .tag {
            background-color: var(--light-bg);
            border: 1px solid var(--border-color);
            padding: 3px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 500;
        }

        /* EDUCATION & LANGUES Grid */
        .bottom-section {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 30px;
        }

        .education-item {
            margin-bottom: 10px;
        }

        .education-title {
            font-weight: 600;
            font-size: 14px;
            color: var(--primary-color);
        }

        .education-school {
            font-size: 13px;
            color: #64748b;
        }

        .lang-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 5px;
            font-size: 13.5px;
        }

        /* PRINT CONFIGURATION */
        @media print {
            body { 
                background: none; 
                -webkit-print-color-adjust: exact; 
                print-color-adjust: exact;
            }
            .page { 
                width: 100%; 
                margin: 0; 
                padding: 20px 40px; 
                box-shadow: none; 
            }
            /* Masquer les URLs bizarres à l'impression */
            a { text-decoration: none; color: inherit; }
            
            /* Saut de page propre */
            .experience-item { page-break-inside: avoid; }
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
    <button class="btn-download no-print" id="download">
        <i class="fas fa-file-pdf"></i> Get PDF
    </button>

    <div class="page" id="imprim">
        <!-- HEADER -->
        <header>
            <div class="photo-container">
                <img src="{{ asset('image.png') }}" alt="slug">
            </div>
            <div class="header-info">
                <h1>Jean-Marius YAO</h1>
                <h2>Développeur Full Stack</h2>
                
                <div class="contact-grid">
                    <a href="#" class="contact-item">
                        <i class="fa-solid fa-location-dot"></i> Abidjan Yopougon
                    </a>
                    <a href="tel:+2250758915153" class="contact-item">
                        <i class="fa-solid fa-phone"></i> +225 07 58 915 153
                    </a>
                    <a href="mailto:yamdev26@gmail.com" class="contact-item">
                        <i class="fa-solid fa-envelope"></i> yamdev26@gmail.com
                    </a>
                    <div class="contact-item">
                        <i class="fa-solid fa-phone"></i> +225 05 54 913 563
                    </div>
                    <!-- AJOUT GITHUB -->
                    <a href="https://github.com/yamdev26" class="contact-item" style="grid-column: span 2;">
                        <i class="fa-brands fa-github"></i> github.com/yamdev26
                    </a>
                </div>
            </div>
        </header>

        <!-- SUMMARY -->
        <section class="summary">
            <p>
                Développeur Full Stack avec plus de 4 ans d'expérience dans la conception, le développement et l'optimisation d'applications performantes et sécurisées. Capable de porter une responsabilité technique complète sur des projets à forte valeur ajoutée, je suis autonome et orienté vers la livraison de solutions digitales de qualité.
            </p>
        </section>

        <!-- EXPERIENCE -->
        <section class="experience">
            <h3 class="section-title"><i class="fa-solid fa-briefcase"></i> Expériences Professionnelles</h3>

            <!-- Job 1 -->
            <div class="experience-item">
                <div class="job-header">
                    <div>
                        <span class="job-title">Développeur Full Stack</span> | <span class="company">EDUCAS</span>
                    </div>
                    <span class="date">Août 2024 - Présent</span>
                </div>
                <ul class="tasks">
                    <li>Conception et développement d'applications web et mobiles, en assurant la sécurité et la performance des solutions.</li>
                    <li>Définition et mise en œuvre d'architectures Cloud et DevOps pour optimiser le déploiement.</li>
                    <li>Rédaction de spécifications technico-fonctionnelles claires pour les projets clients.</li>
                    <li>Veille technologique régulière sur les tendances émergentes en développement.</li>
                </ul>
            </div>

            <!-- Job 2 -->
            <div class="experience-item">
                <div class="job-header">
                    <div>
                        <span class="job-title">Développeur Full Stack</span> | <span class="company">GENESTARTECHNOLOGIES</span>
                    </div>
                    <span class="date">Mars 2023 - Juil 2024</span>
                </div>
                <ul class="tasks">
                    <li>Développement d'applications web en utilisant React, Laravel, Flutter et Dart.</li>
                    <li>Optimisation du code pour améliorer la performance et la sécurité des applications.</li>
                    <li>Implémentation d'API et intégration de services externes avec Laravel.</li>
                </ul>
            </div>

            <!-- Job 3 -->
            <div class="experience-item">
                <div class="job-header">
                    <div>
                        <span class="job-title">Développeur Full Stack</span> | <span class="company">NGSER</span>
                    </div>
                    <span class="date">Déc 2019 - Mars 2022</span>
                </div>
                <ul class="tasks">
                    <li>Développement back-end en utilisant PHP.</li>
                    <li>Documentation technique exhaustive sur les fonctionnalités des projets développés.</li>
                    <li>Implémentation d'API et intégration de services externes avec PHP.</li>
                </ul>
            </div>
        </section>

        <!-- SKILLS -->
        <section class="skills">
            <h3 class="section-title"><i class="fa-solid fa-code"></i> Compétences Techniques</h3>
            <div class="skills-grid">
                <div class="skill-category">
                    <strong>Langages</strong>
                    <div class="tags">
                        <span class="tag">PHP</span>
                        <span class="tag">Python</span>
                        <span class="tag">JavaScript</span>
                        <span class="tag">SQL</span>
                    </div>
                </div>
                <div class="skill-category">
                    <strong>Frameworks</strong>
                    <div class="tags">
                        <span class="tag">Laravel</span>
                        <span class="tag">React.js</span>
                        <span class="tag">Flutter</span>
                    </div>
                </div>
                <div class="skill-category">
                    <strong>Base de données</strong>
                    <div class="tags">
                        <span class="tag">MySQL</span>
                        <span class="tag">PostgreSQL</span>
                    </div>
                </div>
                <div class="skill-category">
                    <strong>Outils & API</strong>
                    <div class="tags">
                        <span class="tag">Git / GitHub</span>
                        <span class="tag">Postman</span>
                        <span class="tag">Docker</span>
                        <span class="tag">REST API</span>
                    </div>
                </div>
            </div>
        </section>

        <!-- EDUCATION & LANGUES -->
        <div class="bottom-section">
            <section class="education">
                <h3 class="section-title"><i class="fa-solid fa-graduation-cap"></i> Formation</h3>
                
                <div class="education-item">
                    <div class="education-title">Licence - Développement d'Application et E-Service</div>
                    <div class="education-school">UVCI</div>
                </div>

                <div class="education-item">
                    <div class="education-title">BTS - Informatique Développeur d'Application</div>
                    <div class="education-school">EIT – NTIC</div>
                </div>
            </section>

            <section class="languages">
                <h3 class="section-title"><i class="fa-solid fa-language"></i> Langues</h3>
                <div class="lang-item">
                    <span>Français</span>
                    <span>Natif</span>
                </div>
                <div class="lang-item">
                    <span>Anglais</span>
                    <span>Technique</span>
                </div>
            </section>
        </div>

    </div>

    <script>
        const btn = document.getElementById('download');
        btn.addEventListener('click', () => {
            const element = document.getElementById('imprim');

            // Options PDF
            const opt = {
                margin:       0,
                filename:     'CV_Jean-Marius_YAO.pdf',
                image:        { type: 'jpeg', quality: 0.98 },
                html2canvas:  { scale: 2, useCORS: true, backgroundColor: '#ffffff' },
                jsPDF:        { unit: 'mm', format: 'a4', orientation: 'portrait' }
            };

            // Générer / télécharger
            html2pdf().set(opt).from(element).save();
        });
    </script>
</body>
</html>