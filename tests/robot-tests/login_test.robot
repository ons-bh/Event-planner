*** Settings ***
Documentation     Suite de tests système pour Event Planner ( Robot Framework)
...               Couvre la page de connexion.
Library           SeleniumLibrary

*** Variables ***
${LOGIN URL}      http://127.0.0.1:8000/login
${BROWSER}        Chrome
${EMAIL}          test@example.com
${PASSWORD}       password
${INVALID_USER}   wrong@example.com
${INVALID_PASS}   wrongpassword

*** Test Cases ***
Affichage Page Connexion
    [Documentation]    Vérifie que la page de login se charge avec les bons champs.
    Open Browser    ${LOGIN URL}    ${BROWSER}
    Maximize Browser Window
    Page Should Contain Element    name:email
    Page Should Contain Element    name:password
    Page Should Contain Element    xpath://button[@type='submit']
    [Teardown]    Close Browser

Tentative Connexion Echouee
    [Documentation]    Vérifie le message d'erreur avec de mauvais identifiants.
    Open Browser    ${LOGIN URL}    ${BROWSER}
    Input Text      name:email      ${INVALID_USER}
    Input Password  name:password   ${INVALID_PASS}
    Click Element   xpath://button[@type='submit']
    # Attendre que l'élément d'erreur soit visible (plus robuste que le texte exact)
    Wait Until Element Is Visible    css:.invalid-feedback    timeout=10s
    # Vérifier qu'il contient un mot clé pertinent (credentials ou identifiants)
    Element Should Contain    css:.invalid-feedback    credentials
    [Teardown]    Close Browser

# Note: Ce test nécessite que l'utilisateur existe en BDD
# Tentative Connexion Reussie
#     Open Browser    ${LOGIN URL}    ${BROWSER}
#     Input Text      name:email      ${EMAIL}
#     Input Password  name:password   ${PASSWORD}
#     Click Button    type:submit
#     Wait Until Location Contains    /events    timeout=10s
#     [Teardown]    Close Browser
