<?php
// SPDX-License-Identifier: AGPL-3.0-or-later

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class FaqController extends AbstractController
{
    #[Route('/faq', name: 'faq')]
    public function index(): Response
    {
        $faq = [
            [
                'question' => 'Le client mail qui s\'ouvre ne correspond pas à mon email par défaut',
                'answer' => 'Cap-Imp utilise le paramétrage de votre poste de travail. Il est sans doute mal paramétré. Voyons ça ensemble.
                <UL>
                <LI> Changer l\'application de messagerie par défaut : 
                    <UL>
                        <LI>Ouvrez le menu Paramètres de Windows en appuyant sur les touches Windows + I. </LI>
                        <LI>Lorsque l’onglet Paramètres s’ouvre, cliquez sur l’option Applications et sélectionnez Applications par défaut. </LI>
                        <LI>Allez dans la barre de menu de recherche et tapez le nom de l’application de messagerie que vous souhaitez configurer comme client de messagerie par défaut. </LI>
                        <LI>Cliquez sur le client de messagerie qui apparaît.</LI>
                        <LI>Cliquez ensuite sur le bouton MAILTO et définissez la nouvelle application de messagerie par défaut que vous souhaitez utiliser. </LI>
                    </UL>
                </LI>
                <LI> Changer le client de messagerie sur votre navigateur web : 
                    <UL>
                        <LI><strong> Mozilla Firefox </strong> 
                            <UL>
                                <LI>Cliquez sur Paramètres > Général</LI>
                                <LI>Dans la section Applications, recherchez l’option mailto dans le champ Type de contenu.</LI>
                                <LI>Cliquez sur le menu déroulant qui se trouve devant</LI>
                                <LI>Sélectionnez le client de messagerie que vous souhaitez utiliser</LI>
                            </UL>
                        </LI>
                    </UL>
                    <LI><strong> Google Chrome </strong>
                        <UL>
                            <LI>Allez dans les Paramètres de Chrome et sélectionnez Confidentialité et sécurité > Paramètres des sites.</LI>
                            <LI>Cliquez ensuite sur Autorisations supplémentaires et sélectionnez Gestionnaires des protocoles.</LI>
                            <LI>Cochez la case d’option Les sites peuvent demander à gérer des protocoles</LI>
                            <LI>Supprimez le protocole Gmail de la liste Non autorisés à gérer les protocoles.</LI>
                        </UL>
                    </LI>
                </UL>'

            ],
            [
                'question' => 'Que signifient les étoiles des produits ?',
                'answer' => 'Cap-Imp calcule un indicateur de pertinence de chaque produit
                    <ul>
                        <li>
                            Niveau 0-1 
                            <ul>
                                <li>
                                    <strong>Description :</strong>
                                    Un "produit" minimaliste : des données brutes exportées sans transformation ni contexte.
                                    Format statique (CSV, Excel), sans API ni intégration.
                                </li>
                                <li>
                                    <strong>Valeur :</strong>
                                    Faible. L’utilisateur doit tout nettoyer et analyser lui-même.
                                </li>
                            </ul>
                        </li>
                        <li>
                            Niveau 1-2 
                            <ul>
                                <li>
                                    <strong>Description :</strong>
                                    Un produit qui fournit un accès structuré aux données via une API ou un connecteur dédié.
                                    Données propres et documentées, avec un accès programmatique.
                                </li>
                                <li>
                                    <strong>Valeur :</strong>
                                    Moyenne. Gain de temps grâce à l’automatisation, mais peu de valeur ajoutée (pas d’analyses ni d’insights).
                                </li>
                            </ul>
                        </li>
                        <li>
                            Niveau 2-3 
                            <ul>
                                <li>
                                    <strong>Description :</strong>
                                    Un produit clé en main : données + métadonnées + outils d’analyse intégrés (ex : dashboard).
                                    Intégration avec des outils métiers (Tableau, Power BI), documentation complète, mises à jour automatiques.
                                </li>
                                <li>
                                    <strong>Valeur :</strong>
                                    Élevée. L’utilisateur accède à des insights sans compétence technique.
                                </li>
                            </ul>
                        </li>
                        <li>
                            Niveau 3-4 
                            <ul>
                                <li>
                                    <strong>Description :</strong>
                                    Un produit qui va au-delà des données brutes : il inclut des recommandations, des alertes ou des prédictions grâce à l’IA.
                                    Intégration d’algorithmes (ML, NLP), notifications proactives, personnalisation.
                                </li>
                                <li>
                                    <strong>Valeur :</strong>
                                    Très élevée. L’utilisateur reçoit des actions claires, pas juste des données.
                                </li>
                            </ul>
                        </li>
                        <li>
                            Niveau 4-5
                            <ul>
                                <li>
                                    <strong>Description :</strong>
                                    Un produit qui s’intègre dans un écosystème plus large, avec des boucles de feedback, des marketplaces ou des partenariats data.
                                    Auto-amélioration (feedback utilisateur), monétisation (abonnements, marketplace), interopérabilité.
                                </li>
                                <li>
                                    <strong>Valeur :</strong>
                                    Transformative. L’utilisateur accède à un réseau de données et crée de la valeur nouvelle.
                                </li>
                            </ul>
                        </li>
                    </ul>'

            ],
            [
                'question' => 'Que signifient les tags des produits ?',
                'answer' => 'Cap-Imp vous indique sur l\'utilisabilité du produit : domaine fonctionnel, nature, qualité des données, accessibilité
                    <ul>
                        <li>
                            <strong>Domaine : </strong> domaine métier principal du produit. La validation est faite par l’owner de ce domaine.
                        </li>
                        <li>
                            <strong>Nature : </strong> nature technique du produit : tableau de bord, modèle d’IA, fichier de données, ...
                        <li>
                            <strong>Valide : </strong> le produit a été testé (tag vert), les données et leur qualité ont été validées par le(s) data owner(s) ou non (tag marron)
                        </li>
                        <li>
                            <strong>Libre Service : </strong> le produit est directement utilisable (tag vert) ou non (tag marron) avec ou sans besoin de validation par le product owner (consultez les Conditions d\'utilisation"
                        </li>
                    </ul>'

            ]
            // Ajoutez d'autres questions et réponses ici
        ];

        return $this->render('faq/index.html.twig', [
            'faq' => $faq,
        ]);
    }
}