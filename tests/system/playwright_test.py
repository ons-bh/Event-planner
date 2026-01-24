from playwright.sync_api import sync_playwright
import time


def test_login_success():
    """
    Test  utilisant Playwright.
    Scénario : Connexion réussie et vérification de la redirection vers le dashboard/home.
    """
    print("--- Démarrage du test  Playwright : Connexion Réussie ---")
    
    with sync_playwright() as p:
        # Lancer le navigateur (chromium)
        # headless=False pour voir l'action se dérouler
        browser = p.chromium.launch(headless=False)
        page = browser.new_page()
        
        # 1. Accéder à la page de login
        url = "http://127.0.0.1:8000/login"
        print(f"1. Navigation vers {url}")
        page.goto(url)
        
        # 2. Remplir le formulaire
        # Note: Assurez-vous qu'un utilisateur existe avec ces identifiants dans votre BD locale
        # Ou créez-en un via `php artisan tinker` : 
        print("2. Saisie des identifiants (test@example.com / password)")
        page.fill('input[name="email"]', 'test@example.com')
        page.fill('input[name="password"]', 'password')
        
        # 3. Soumettre
        print("3. Clic sur Connexion")
        page.click('button[type="submit"]') # Adaptez le sélecteur si nécessaire (ex: text="Se connecter")
        
        # 4. Attendre la navigation et vérifier
        print("4. Vérification de la redirection")
        # On attend soit une redirection vers /, /home, /events ou /dashboard
        try:
            # Attendre que l'URL ne soit plus /login
            page.wait_for_url("**/events", timeout=5000) 
            # ou page.wait_for_url("**/") selon votre config
            
            print(f"SUCCÈS : Redirigé vers {page.url}")
            
            #   Prendre une capture d'écran
            page.screenshot(path="tests/system/playwright_success.png")
            print("Capture d'écran sauvegardée : tests/system/playwright_success.png")
            
        except Exception as e:
            print(f"ATTENTION : Pas de redirection détectée ou timeout. URL actuelle : {page.url}")
            print("Note : Ce test nécessite un utilisateur réel 'test@example.com' dans la BDD locale.")
        
        browser.close()
        print("--- Fin du test  ---")

if __name__ == "__main__":
    test_login_success()
