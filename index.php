<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RDC Météo Pro - Prévisions Météorologiques</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <!-- Header -->
    <header>
        <div class="header-content">
            <span style="font-size: 2rem;">☁️</span>
            <div>
                <h1>RDC Météo Pro</h1>
                <p>Prévisions météorologiques pour la République Démocratique du Congo</p>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <div class="container">
        <main>
            <!-- Sidebar - City Selector -->
            <aside>
                <div class="card">
                    <div class="city-selector">
                        <h3>Villes principales</h3>
                        <div class="city-grid" id="city-grid">
                            <div class="loading-container">
                                <div class="loading"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </aside>

            <!-- Main Content Area -->
            <section>
                <!-- Weather Display -->
                <div id="weather-container" class="loading-container">
                    <div class="loading"></div>
                </div>

                <!-- Forecast -->
                <div id="forecast-container" class="card forecast-section">
                    <div class="loading-container">
                        <div class="loading"></div>
                    </div>
                </div>

                <!-- Alerts -->
                <div id="alerts-container" class="card alerts-section" style="display: none;">
                </div>
            </section>
        </main>
    </div>

    <!-- Footer -->
    <footer>
        <p>&copy; 2026 RDC Météo Pro - Tous droits réservés</p>
    </footer>

    <!-- Scripts -->
    <script src="assets/js/app.js"></script>
</body>
</html>
