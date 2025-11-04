<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Seed a couple of FAQs so we can test the chatbot
        DB::table('faqs')->upsert([
  // Général / Plateforme
  ['question'=>'Qu’est-ce que 7erfa.ma ?',
   'answer'=>"7ERFA met en relation des clients et des artisans vérifiés (carrelage, plomberie, menuiserie, etc.). Tu choisis un service, une ville, puis tu demandes un devis à l’artisan.",
   'aliases'=>json_encode(['c est quoi 7erfa','a quoi sert 7erfa','comment ça marche 7erfa','about 7erfa']),
   'tags'=>'general,platform'],

  ['question'=>'Quels services sont disponibles ?',
   'answer'=>"Exemples : carrelage, électricité, jardinage, maçonnerie, menuiserie, nettoyage, peinture, plomberie, polissage, serrurerie. Le catalogue peut évoluer.",
   'aliases'=>json_encode(['liste services','types de services','catégories de service']),
   'tags'=>'services,categories'],

  // Compte / Connexion
  ['question'=>'Comment créer un compte ?',
   'answer'=>"Clique sur « Signup », remplis le formulaire ou utilise Google/Facebook pour t’inscrire rapidement.",
   'aliases'=>json_encode(['ouvrir compte','inscription','sign up','s inscrire']),
   'tags'=>'compte,auth'],

  ['question'=>'Je n’arrive pas à me connecter',
   'answer'=>"Vérifie l’e-mail/mot de passe. Sinon, utilise « Mot de passe oublié ? » ou connecte-toi avec Google/Facebook.",
   'aliases'=>json_encode(['login impossible','connexion échouée','probleme connexion']),
   'tags'=>'compte,connexion'],

  ['question'=>'Comment réinitialiser mon mot de passe ?',
   'answer'=>"Depuis « Login », clique « Mot de passe oublié ? », saisis ton e-mail et suis les instructions reçues.",
   'aliases'=>json_encode(['reset password','mdp oublié','changer mot de passe']),
   'tags'=>'compte,mdp'],

  // Réservation / Devis
  ['question'=>'Comment réserver un artisan ?',
   'answer'=>"Choisis un service et une ville, clique « Rechercher », puis utilise « Demander un devis » sur la fiche artisan.",
   'aliases'=>json_encode(['réserver','prendre rdv','rendez-vous','booking','rdv artisan','obtenir devis','fixer une date']),
   'tags'=>'reservation,rdv,devis'],

  ['question'=>'Comment demander un devis ?',
   'answer'=>"Ouvre la fiche de l’artisan, clique « Demander un devis », précise la date, le lieu et la description des travaux.",
   'aliases'=>json_encode(['obtenir un devis','faire un devis','prix estimé','estimation']),
   'tags'=>'devis,reservation'],

  ['question'=>'Puis-je choisir une date précise ?',
   'answer'=>"Oui. Indique la date souhaitée dans la demande de devis. L’artisan confirme selon sa disponibilité.",
   'aliases'=>json_encode(['date exacte','choisir jour','planifier date']),
   'tags'=>'reservation,disponibilite'],

  ['question'=>'Comment modifier la date après envoi ?',
   'answer'=>"Ouvre la conversation avec l’artisan depuis la messagerie et propose une nouvelle date.",
   'aliases'=>json_encode(['changer rendez vous','replanifier','modifier la date']),
   'tags'=>'reservation,replanification'],

  // Paiement / Prix
  ['question'=>'Comment se passe le paiement ?',
   'answer'=>"Le paiement se fait directement avec l’artisan (cash/accord convenu). 7ERFA ne facture pas le client.",
   'aliases'=>json_encode(['payer','prix','coût','payment','price','facturation']),
   'tags'=>'paiement,price'],

  ['question'=>'Le devis est-il gratuit ?',
   'answer'=>"Oui, la demande de devis sur 7ERFA est gratuite pour le client.",
   'aliases'=>json_encode(['payer devis','frais devis']),
   'tags'=>'devis,couts'],

  ['question'=>'Les prix affichés sont-ils fixes ?',
   'answer'=>"Les prix affichés sont indicatifs. Le tarif final est confirmé avec l’artisan après évaluation de la demande.",
   'aliases'=>json_encode(['prix final','tarif définitif','estimation']),
   'tags'=>'prix,tarifs'],

  // Messagerie / Notifications
  ['question'=>'Où voir mes messages ?',
   'answer'=>"Clique sur l’icône de messagerie (en haut). Tes conversations avec les artisans et l’équipe s’y trouvent.",
   'aliases'=>json_encode(['chat','discussion','inbox','boite de réception']),
   'tags'=>'messagerie,chat'],

  ['question'=>'Je n’ai pas de réponse de l’artisan',
   'answer'=>"Réponds dans la messagerie pour relancer. Si besoin, pose ta question au chatbot : nous transmettrons à l’équipe.",
   'aliases'=>json_encode(['artisan ne repond pas','aucune réponse']),
   'tags'=>'messagerie,relance'],

  // Favoris
  ['question'=>'Comment ajouter un service en favori ?',
   'answer'=>"Clique sur l’icône cœur depuis une carte service ou une fiche. Tu trouveras tes favoris dans l’icône cœur du menu.",
   'aliases'=>json_encode(['like service','enregistrer service','wishlist']),
   'tags'=>'favoris,likes'],

  // Annulation / Modification
  ['question'=>'Comment annuler une demande ?',
   'answer'=>"Ouvre la conversation et informe l’artisan. Aucune pénalité côté plateforme ; respecte les conditions convenues avec l’artisan.",
   'aliases'=>json_encode(['annuler rdv','supprimer demande','annulation']),
   'tags'=>'annulation,reservation'],

  ['question'=>'Puis-je modifier la demande après envoi ?',
   'answer'=>"Oui, en écrivant à l’artisan dans la messagerie (détails, photos, horaires).",
   'aliases'=>json_encode(['changer infos','modifier devis']),
   'tags'=>'modification,demande'],

  // Zones / Disponibilité
  ['question'=>'Dans quelles villes intervenez-vous ?',
   'answer'=>"Les artisans couvrent principalement Casablanca et environs (liste variable selon l’artisan). Vérifie la fiche avant d’envoyer le devis.",
   'aliases'=>json_encode(['zone intervention','villes couvertes','où dispo']),
   'tags'=>'zones,villes'],

  ['question'=>'L’artisan se déplace-t-il chez moi ?',
   'answer'=>"Oui si sa zone couvre ton adresse. Indique le lieu exact dans la demande pour confirmation.",
   'aliases'=>json_encode(['déplacement a domicile','venir chez moi','intervention domicile']),
   'tags'=>'deplacement,zone'],

  // Qualité / Avis
  ['question'=>'Les artisans sont-ils vérifiés ?',
   'answer'=>"Nous vérifions les profils (coordonnées, activité). Consulte les avis et la note sur chaque fiche.",
   'aliases'=>json_encode(['artisan fiable','verification','confiance']),
   'tags'=>'qualite,verification'],

  ['question'=>'Comment laisser un avis ?',
   'answer'=>"Après l’intervention, retourne sur la fiche de l’artisan et écris un avis avec une note.",
   'aliases'=>json_encode(['noter artisan','evaluation','review']),
   'tags'=>'avis,notation'],

  // Sécurité / Confidentialité
  ['question'=>'Mes données sont-elles protégées ?',
   'answer'=>"Oui, nous utilisons des pratiques standard (mots de passe hachés, accès restreints). Évite de partager des infos sensibles en public.",
   'aliases'=>json_encode(['confidentialité','protection donnees','securite']),
   'tags'=>'securite,rgpd'],

  // Artisan (côté prestataire)
  ['question'=>'Je suis artisan, comment m’inscrire ?',
   'answer'=>"Crée un compte, choisis « Artisan », complète le profil (service, ville, tarifs indicatifs) et publie tes services.",
   'aliases'=>json_encode(['devenir artisan','compte artisan','inscription artisan']),
   'tags'=>'artisan,onboarding'],

  ['question'=>'Comment gérer mon calendrier ?',
   'answer'=>"Depuis ton espace artisan, mets à jour tes disponibilités (calendrier) et réponds rapidement aux demandes via la messagerie.",
   'aliases'=>json_encode(['planning artisan','disponibilite artisan','calendar']),
   'tags'=>'artisan,calendrier'],

  // Média / Blog
  ['question'=>'À quoi sert la section Blog ?',
   'answer'=>"Le blog partage des conseils travaux, inspirations et actualités 7ERFA.",
   'aliases'=>json_encode(['blog utilite','articles','conseils']),
   'tags'=>'blog,infos'],

  // Support
  ['question'=>'Comment contacter l’assistance 7ERFA ?',
   'answer'=>"Écris d’abord au chatbot. S’il ne peut pas répondre, ta question est transmise à l’équipe via la messagerie.",
   'aliases'=>json_encode(['contacter support','aide 7erfa','assistance']),
   'tags'=>'support,contact'],

  // Catégories spécifiques (exemples courts)
  ['question'=>'Proposez-vous des services de plomberie ?',
   'answer'=>"Oui, tu peux trouver des plombiers depuis la page Services → Plomberie.",
   'aliases'=>json_encode(['plombier dispo','fuite eau','installation sanitaire']),
   'tags'=>'plomberie,services'],

  ['question'=>'Faites-vous de la peinture ?',
   'answer'=>"Oui. Va sur Services → Peinture, puis demande un devis à un artisan.",
   'aliases'=>json_encode(['peintre','rafraichir murs','peinture maison']),
   'tags'=>'peinture,services'],

  ['question'=>'Carrelage et pose de carreaux ?',
   'answer'=>"Oui, catégorie Carrelage. Décris la surface et le type de carreaux dans la demande.",
   'aliases'=>json_encode(['carreleur','pose carrelage','carrelage sol mur']),
   'tags'=>'carrelage,services'],
], ['question']);

// --- MORE FAQs (short, precise, with aliases) ---
$rows = [
  // Contact / Messaging
  [
    'question' => "Je peux contacter l’artisan par téléphone ?",
    'answer'   => "Commence par la messagerie. Le numéro peut être échangé après acceptation du devis si nécessaire.",
    'aliases'  => json_encode(['telephone','appeler','numero artisan','phone']),
    'tags'     => 'contact,phone,messagerie',
  ],
  [
    'question' => "Je ne peux pas contacter l’artisan",
    'answer'   => "Ouvre la messagerie depuis sa fiche ou ton menu messages. Si le problème persiste, dis-le au chatbot pour transmettre à l’équipe.",
    'aliases'  => json_encode(['contacter artisan impossible','pas de réponse artisan','bloqué a contacter']),
    'tags'     => 'messagerie,contact,assistance',
  ],
  [
    'question' => "Où voir mes notifications ?",
    'answer'   => "Tes notifications (réponses, devis, favoris) sont accessibles depuis l’icône cloche en haut.",
    'aliases'  => json_encode(['alertes','nouveaux messages','notifications ou sont']),
    'tags'     => 'notifications,ui',
  ],

  // Reservation / Devis – plus de variantes
  [
    'question' => "Puis-je envoyer des photos dans la demande ?",
    'answer'   => "Oui. Ajoute 1–5 photos (jpg/png) pour aider l’artisan à estimer le travail.",
    'aliases'  => json_encode(['ajouter photo','envoyer images','upload photos']),
    'tags'     => 'devis,media,photos',
  ],
  [
    'question' => "Quel est le délai moyen de réponse ?",
    'answer'   => "La plupart des artisans répondent sous 24h ouvrées. Relance dans la messagerie si besoin.",
    'aliases'  => json_encode(['temps de réponse','delai reponse','combien temps repond']),
    'tags'     => 'delai,reponse,devis',
  ],
  [
    'question' => "Intervention urgente possible ?",
    'answer'   => "Oui selon disponibilité. Écris « URGENT » dans la demande et précise l’heure souhaitée.",
    'aliases'  => json_encode(['urgence','urgent','rapidement','tout de suite']),
    'tags'     => 'urgent,reservation',
  ],
  [
    'question' => "Interventions le soir ou week-end ?",
    'answer'   => "Certains artisans acceptent (avec éventuel surcoût). Indique tes créneaux dans la demande.",
    'aliases'  => json_encode(['nuit','soir','weekend','dimanche']),
    'tags'     => 'horaires,disponibilite',
  ],
  [
    'question' => "Comment suivre ma demande de devis ?",
    'answer'   => "Depuis la messagerie : ouvre la conversation liée à l’artisan pour voir l’état et échanger.",
    'aliases'  => json_encode(['statut devis','suivi devis','où est ma demande']),
    'tags'     => 'devis,suivi',
  ],
  [
    'question' => "Le devis peut-il changer après la visite ?",
    'answer'   => "Oui si la situation réelle diffère. L’artisan confirme le prix final avant travaux.",
    'aliases'  => json_encode(['prix change','devis modifié','surprise tarif']),
    'tags'     => 'devis,prix',
  ],
  [
    'question' => "Je veux annuler ma demande",
    'answer'   => "Écris à l’artisan dans la conversation pour annuler proprement. Pas de pénalité côté plateforme.",
    'aliases'  => json_encode(['annuler devis','supprimer demande','stop reservation']),
    'tags'     => 'annulation,devis',
  ],
  [
    'question' => "Puis-je reprogrammer la date ?",
    'answer'   => "Oui, propose une nouvelle date à l’artisan dans la messagerie.",
    'aliases'  => json_encode(['changer date','modifier rendez vous','replanifier']),
    'tags'     => 'replanification,rdv',
  ],

  // Paiement / Facture / Entreprise
  [
    'question' => "Acceptez-vous carte ou virement ?",
    'answer'   => "Le paiement se règle directement avec l’artisan (moyen à convenir entre vous).",
    'aliases'  => json_encode(['payer carte','virement bancaire','cb paiement']),
    'tags'     => 'paiement,carte,virement',
  ],
  [
    'question' => "Puis-je recevoir une facture ?",
    'answer'   => "Demande la facture directement à l’artisan. 7ERFA ne facture pas le client final.",
    'aliases'  => json_encode(['facture tva','recu','invoice']),
    'tags'     => 'facture,tva',
  ],
  [
    'question' => "Travail pour entreprise / B2B ?",
    'answer'   => "Oui. Décris le besoin (volume, adresse, délais) ; nous orienterons vers des profils adaptés.",
    'aliases'  => json_encode(['societe','entreprise','professionnel']),
    'tags'     => 'b2b,entreprise',
  ],

  // Compte / Profil
  [
    'question' => "Comment changer mon e-mail ?",
    'answer'   => "Ouvre ton profil → paramètres, modifie l’e-mail puis confirme via le lien reçu.",
    'aliases'  => json_encode(['modifier email','changer adresse mail']),
    'tags'     => 'compte,email',
  ],
  [
    'question' => "Je n’ai pas reçu l’e-mail de confirmation",
    'answer'   => "Vérifie le spam. Sinon renvoie la confirmation depuis la page profil.",
    'aliases'  => json_encode(['pas de mail','mail non recu','validation email']),
    'tags'     => 'email,confirmation',
  ],
  [
    'question' => "Comment supprimer mon compte ?",
    'answer'   => "Écris-nous via le chatbot : nous traiterons la suppression conformément à la loi.",
    'aliases'  => json_encode(['fermer compte','supprimer profil','delete account']),
    'tags'     => 'compte,rgpd',
  ],
  [
    'question' => "Changer mon numéro de téléphone",
    'answer'   => "Modifie le champ téléphone dans ton profil puis sauvegarde.",
    'aliases'  => json_encode(['modifier telephone','changer numero']),
    'tags'     => 'profil,telephone',
  ],

  // Favoris
  [
    'question' => "Où retrouver mes favoris ?",
    'answer'   => "Clique sur l’icône cœur du menu pour voir tous tes favoris récents.",
    'aliases'  => json_encode(['likes','services enregistrés','wishlist']),
    'tags'     => 'favoris,likes',
  ],
  [
    'question' => "Comment retirer un favori ?",
    'answer'   => "Clique à nouveau sur le cœur du service pour le retirer.",
    'aliases'  => json_encode(['supprimer favori','annuler like']),
    'tags'     => 'favoris,ui',
  ],

  // Qualité / Avis / Litiges
  [
    'question' => "Et si l’artisan arrive en retard ?",
    'answer'   => "Contacte-le dans la messagerie. En cas de souci, informe l’équipe via le chatbot.",
    'aliases'  => json_encode(['artisan en retard','pas venu','absent']),
    'tags'     => 'retard,assistance',
  ],
  [
    'question' => "Comment signaler un problème ?",
    'answer'   => "Écris « signaler un problème » au chatbot en précisant la demande et l’artisan.",
    'aliases'  => json_encode(['plainte','litige','probleme service']),
    'tags'     => 'support,litige',
  ],
  [
    'question' => "Comment fonctionnent les avis ?",
    'answer'   => "Après l’intervention, laisse une note et un commentaire depuis la fiche.",
    'aliases'  => json_encode(['laisser avis','notation','review']),
    'tags'     => 'avis,notation',
  ],

  // Zones / Langues
  [
    'question' => "Couvrez-vous d’autres villes que Casablanca ?",
    'answer'   => "Principalement Casablanca et environs, mais l’offre s’étend. Vérifie chaque fiche.",
    'aliases'  => json_encode(['marrakech rabat fes','autres villes','zone couverture']),
    'tags'     => 'zones,villes',
  ],
  [
    'question' => "Site disponible en arabe ?",
    'answer'   => "L’interface est en FR. Tu peux poser ta question en arabe/darija : nous la comprendrons.",
    'aliases'  => json_encode(['langue arabe','darija','changer langue']),
    'tags'     => 'langue,ar',
  ],

  // Sécurité / Données
  [
    'question' => "Mes données sont-elles partagées ?",
    'answer'   => "Non, seulement ce qui est nécessaire pour le service (ex. coordonnées avec l’artisan).",
    'aliases'  => json_encode(['donnees partage','confidentialite','privacy']),
    'tags'     => 'rgpd,confidentialite',
  ],
  [
    'question' => "Comment 7ERFA vérifie les artisans ?",
    'answer'   => "Nous vérifions identité/coordonnées et la cohérence du profil. Consulte aussi la note/avis.",
    'aliases'  => json_encode(['verification artisan','fiable','serieux']),
    'tags'     => 'verifications,qualite',
  ],

  // Problèmes techniques
  [
    'question' => "Je ne peux pas envoyer ma demande",
    'answer'   => "Vérifie les champs obligatoires (service, ville, description). Recharge la page et réessaie.",
    'aliases'  => json_encode(['bug envoi','erreur formulaire','submit impossible']),
    'tags'     => 'bug,formulaire',
  ],
  [
    'question' => "Photos trop lourdes",
    'answer'   => "Réduis la taille (<5 Mo/photo) et privilégie jpg/png.",
    'aliases'  => json_encode(['taille image','upload echoue','poids photo']),
    'tags'     => 'photos,upload',
  ],
  [
    'question' => "Je ne reçois pas les notifications",
    'answer'   => "Active les notifications du navigateur et vérifie que tu es connecté.",
    'aliases'  => json_encode(['aucune notif','push desactivees']),
    'tags'     => 'notifications,tech',
  ],

  // Catégories spécifiques (raccourcis)
  [
    'question' => "Électricité : panne ou installation ?",
    'answer'   => "Oui, ouvre Services → Électricité, décris la panne ou l’installation et demande un devis.",
    'aliases'  => json_encode(['electricien','prise court-circuit','tableau elec']),
    'tags'     => 'electricite,services',
  ],
  [
    'question' => "Plomberie : fuite ou robinetterie ?",
    'answer'   => "Oui, Services → Plomberie, précise l’emplacement et ajoute une photo.",
    'aliases'  => json_encode(['plombier','fuite eau','evier','wc']),
    'tags'     => 'plomberie,services',
  ],
  [
    'question' => "Serrurerie : porte bloquée ?",
    'answer'   => "Oui, Services → Serrurerie. Indique l’adresse et l’urgence.",
    'aliases'  => json_encode(['serrure','cle perdue','porte fermee']),
    'tags'     => 'serrurerie,services',
  ],
  [
    'question' => "Peinture intérieure ?",
    'answer'   => "Oui, Services → Peinture. Donne surface, état des murs et couleur.",
    'aliases'  => json_encode(['peintre','rafraichir murs','peinture maison']),
    'tags'     => 'peinture,services',
  ],
  [
    'question' => "Menuiserie : portes, placards ?",
    'answer'   => "Oui, Services → Menuiserie. Décris le matériau et les dimensions.",
    'aliases'  => json_encode(['menuisier','bois','placard']),
    'tags'     => 'menuiserie,services',
  ],
  [
    'question' => "Maçonnerie : mur, dalle, ouverture ?",
    'answer'   => "Oui, Services → Maçonnerie. Précise dimension et accès.",
    'aliases'  => json_encode(['macon','beton','cloison']),
    'tags'     => 'maconnerie,services',
  ],
  [
    'question' => "Carrelage : pose ou réparation ?",
    'answer'   => "Oui, Services → Carrelage. Indique surface et type de carreau.",
    'aliases'  => json_encode(['carreleur','faience','carrelage sol']),
    'tags'     => 'carrelage,services',
  ],
  [
    'question' => "Jardinage / entretien ?",
    'answer'   => "Oui, Services → Jardinage. Décris la surface et les travaux souhaités.",
    'aliases'  => json_encode(['jardinier','pelouse','taille haie']),
    'tags'     => 'jardinage,services',
  ],
  [
    'question' => "Nettoyage / ménage ?",
    'answer'   => "Oui, Services → Nettoyage. Précise logement, surface et fréquence.",
    'aliases'  => json_encode(['femme de ménage','nettoyage maison','menage']),
    'tags'     => 'nettoyage,services',
  ],
  [
    'question' => "Polissage / marbre ?",
    'answer'   => "Oui, Services → Polissage. Indique type de sol et m².",
    'aliases'  => json_encode(['cristallisation','polisseur','marbre']),
    'tags'     => 'polissage,services',
  ],

  // Support direct
  [
    'question' => "Comment parler à l’assistance humaine ?",
    'answer'   => "Écris ta question au chatbot. S’il ne peut pas répondre, il transmet un ticket à l’équipe.",
    'aliases'  => json_encode(['contacter support','help','service client']),
    'tags'     => 'support,assistance',
  ],
];

// Add timestamps if missing


// --- EVEN MORE short Q/As (greetings, small-talk, basics) ---
$more = [

  // Greetings / small talk
  [
    'question' => 'Bonjour',
    'answer'   => "Bonjour 👋 ! Je suis l’assistant 7ERFA. Pose ta question (réservation, paiement, etc.) et je t’aide.",
    'aliases'  => json_encode(['salut','cc','coucou','hello','hi','hey','bonsoir','salam','slm','salam aleykoum']),
    'tags'     => 'smalltalk,greeting',
  ],
  [
    'question' => 'Hello',
    'answer'   => "Hi! I’m 7ERFA’s assistant. Ask your question (booking, price, payment) and I’ll help.",
    'aliases'  => json_encode(['hey','hi there','bonjour','salut']),
    'tags'     => 'smalltalk,greeting',
  ],
  [
    'question' => 'Ça va ?',
    'answer'   => "Ça va 😊 Merci ! Dis-moi ce dont tu as besoin (réserver, devis, paiement…).",
    'aliases'  => json_encode(['ca va','kidayr','labas','rak mzyan','how are you']),
    'tags'     => 'smalltalk',
  ],
  [
    'question' => 'Merci',
    'answer'   => "Avec plaisir 🙌. Si tu as une autre question, je suis là.",
    'aliases'  => json_encode(['choukran','thanks','thx','merci beaucoup']),
    'tags'     => 'smalltalk',
  ],
  [
    'question' => 'Au revoir',
    'answer'   => "À bientôt 👋. Reviens quand tu veux pour poser une question.",
    'aliases'  => json_encode(['bye','bslama','see you','ciao']),
    'tags'     => 'smalltalk',
  ],
  [
    'question' => 'Qui es-tu ?',
    'answer'   => "Je suis l’assistant 7ERFA. Je réponds aux questions fréquentes et je transmets à l’équipe si besoin.",
    'aliases'  => json_encode(['tu es qui','cest qui le bot','qui parle','are you a bot']),
    'tags'     => 'smalltalk,about',
  ],
  [
    'question' => 'Parles-tu arabe ou anglais ?',
    'answer'   => "Oui, tu peux écrire en FR, EN ou darija. J’essaie de comprendre au mieux 😉.",
    'aliases'  => json_encode(['do you speak english','tatkalam arabi','katfham darija','language']),
    'tags'     => 'langue',
  ],
  [
    'question' => 'Aide moi',
    'answer'   => "Bien sûr. Dis-moi si c’est pour réserver, demander un devis, payer, modifier la date, etc.",
    'aliases'  => json_encode(['help','j ai besoin d aide','besoin aide','m3awn']),
    'tags'     => 'help',
  ],
  [
    'question' => 'Je suis nouveau',
    'answer'   => "Bienvenue 👋 ! Choisis un service + ville, ouvre une fiche artisan et clique « Demander un devis ».",
    'aliases'  => json_encode(['premiere fois','comment commencer','comment faire']),
    'tags'     => 'onboarding',
  ],

  // Basics / availability / hours / location
  [
    'question' => 'Êtes-vous disponibles 24/7 ?',
    'answer'   => "Le bot répond 24/7. Les artisans répondent surtout en journée (horaires variables).",
    'aliases'  => json_encode(['disponible la nuit','ouverte weekend','open 24 7']),
    'tags'     => 'horaires,disponibilite',
  ],
  [
    'question' => 'Où êtes-vous basés ?',
    'answer'   => "7ERFA opère principalement à Casablanca et environs. L’offre s’étend progressivement.",
    'aliases'  => json_encode(['adresse 7erfa','ou se trouve 7erfa','ville 7erfa']),
    'tags'     => 'zones,infos',
  ],
  [
    'question' => 'Faut-il un compte pour demander un devis ?',
    'answer'   => "Oui, il faut être connecté pour envoyer une demande de devis à un artisan.",
    'aliases'  => json_encode(['utiliser sans compte','demander devis sans inscription']),
    'tags'     => 'compte,devis',
  ],

  // Money / fees / commission / cheap
  [
    'question' => 'Y a-t-il des frais cachés ?',
    'answer'   => "Non. La demande de devis est gratuite pour le client. Le prix final se voit avec l’artisan.",
    'aliases'  => json_encode(['frais supplementaires','frais cache','surcout']),
    'tags'     => 'prix,couts',
  ],
  [
    'question' => '7ERFA prend une commission au client ?',
    'answer'   => "Non, 7ERFA ne facture pas le client final. Le paiement se règle avec l’artisan.",
    'aliases'  => json_encode(['commission client','des frais pour moi','payer la plateforme']),
    'tags'     => 'prix,plateforme',
  ],
  [
    'question' => 'C’est trop cher, comment payer moins ?',
    'answer'   => "Compare plusieurs artisans, précise ton budget et joins des photos pour une estimation plus juste.",
    'aliases'  => json_encode(['moins cher','budget limite','trop cher']),
    'tags'     => 'prix,conseil',
  ],
  [
    'question' => 'Puis-je payer un acompte ?',
    'answer'   => "Vois ça directement avec l’artisan (acompte/étapes). 7ERFA ne gère pas les paiements.",
    'aliases'  => json_encode(['avancer argent','acompte paiement','deposit']),
    'tags'     => 'paiement',
  ],

  // Booking timing & status
  [
    'question' => 'Combien de temps à l’avance réserver ?',
    'answer'   => "Réserve dès que possible. Les créneaux partent vite selon la saison et la demande.",
    'aliases'  => json_encode(['delai reservation','combien de jours avant','reserver quand']),
    'tags'     => 'reservation,delai',
  ],
  [
    'question' => 'Où suivre ma réservation ?',
    'answer'   => "Dans la messagerie liée à l’artisan : tu vois l’historique et l’état de la demande.",
    'aliases'  => json_encode(['statut reservation','suivi demande','ou est ma reservation']),
    'tags'     => 'reservation,suivi',
  ],

  // Messaging / contact extras
  [
    'question' => 'Puis-je envoyer une vidéo ?',
    'answer'   => "En général, envoie surtout des photos. Si besoin d’une vidéo, propose un lien (Drive, etc.).",
    'aliases'  => json_encode(['envoyer video','video possible']),
    'tags'     => 'messagerie,media',
  ],
  [
    'question' => 'Je veux parler à un humain',
    'answer'   => "D’accord. Si je ne peux pas répondre, je transmets ta demande à l’équipe dès que tu es connecté.",
    'aliases'  => json_encode(['agent humain','conseiller','support humain','parler a quelqu un']),
    'tags'     => 'support,escalade',
  ],

  // Account / profile extra
  [
    'question' => 'Comment changer ma photo de profil ?',
    'answer'   => "Ouvre ton profil, clique sur la photo et téléverse une nouvelle image puis sauvegarde.",
    'aliases'  => json_encode(['modifier photo','avatar','changer image']),
    'tags'     => 'compte,profil',
  ],
  [
    'question' => 'Je veux moins de notifications',
    'answer'   => "Vérifie les réglages du navigateur/appareil. Tu peux aussi limiter les e-mails dans tes paramètres.",
    'aliases'  => json_encode(['desactiver notifications','trop de notifications']),
    'tags'     => 'notifications',
  ],

  // Services discovery
  [
    'question' => 'Je ne trouve pas mon service',
    'answer'   => "Cherche une catégorie proche et décris précisément ton besoin. On oriente l’artisan au mieux.",
    'aliases'  => json_encode(['service manquant','autre service','pas dans la liste']),
    'tags'     => 'services,decouverte',
  ],

  // Safety / tips
  [
    'question' => 'Est-ce sûr de payer à l’avance ?',
    'answer'   => "Vois directement avec l’artisan et demande un écrit (devis, échéancier). 7ERFA n’encaisse pas.",
    'aliases'  => json_encode(['securite paiement','payer avant','risque']),
    'tags'     => 'securite,paiement',
  ],

  // Troubleshooting quick answers
  [
    'question' => 'Page ne charge pas',
    'answer'   => "Recharge la page, réessaie en navigation privée et vérifie ta connexion. Si ça persiste, dis-le au chatbot.",
    'aliases'  => json_encode(['bug site','erreur page','page blanche']),
    'tags'     => 'tech,bug',
  ],
  [
    'question' => 'Je n’arrive pas à envoyer les photos',
    'answer'   => "Réduis la taille (<5 Mo/photo) et utilise jpg/png. Réessaie ensuite.",
    'aliases'  => json_encode(['upload impossible','photo passe pas','erreur upload']),
    'tags'     => 'photos,upload',
  ],

  // Short intent-like utterances (very common)
  [
    'question' => 'Devis rapide',
    'answer'   => "Ouvre une fiche artisan, clique « Demander un devis » et ajoute photos + description.",
    'aliases'  => json_encode(['besoin devis','devis maintenant','envoyer devis']),
    'tags'     => 'devis,intent',
  ],
  [
    'question' => 'Urgence artisan',
    'answer'   => "Indique « URGENT » dans ta demande + l’heure souhaitée. Un artisan te répond selon dispo.",
    'aliases'  => json_encode(['urgent artisan','reparation rapide','vite']),
    'tags'     => 'urgent,intent',
  ],
  [
    'question' => 'Moins de 200 MAD',
    'answer'   => "Précise ton budget dans la demande. Compare plusieurs artisans pour trouver une offre adaptée.",
    'aliases'  => json_encode(['budget 200','petit budget','pas cher']),
    'tags'     => 'budget,prix',
  ],

  // Simple confirmations (yes/no – helps fuzzies)
  [
    'question' => 'OK',
    'answer'   => "Parfait 👍. Dis-moi si tu veux réserver, demander un devis ou contacter un artisan.",
    'aliases'  => json_encode(['daccord','oui','c est bon','mzyan']),
    'tags'     => 'smalltalk,confirm',
  ],
  [
    'question' => 'Je n’ai pas compris',
    'answer'   => "Pas de souci. Reformule en précisant service + ville + budget (si possible).",
    'aliases'  => json_encode(['pas compris','explique autrement','repeat please']),
    'tags'     => 'clarification',
  ],

  // Artisan side (extra)
  [
    'question' => 'Artisan : documents nécessaires ?',
    'answer'   => "Profil complet (coordonnées), catégorie de service, tarifs indicatifs et photos de réalisations.",
    'aliases'  => json_encode(['paperasse artisan','inscription documents','artisans docs']),
    'tags'     => 'artisan,onboarding',
  ],
  [
    'question' => 'Artisan : y a-t-il des frais ?',
    'answer'   => "Renseigne-toi dans ton espace artisan. Pour le client final, la demande de devis est gratuite.",
    'aliases'  => json_encode(['artisan payant','combien ca coute artisan']),
    'tags'     => 'artisan,tarifs',
  ],
];


$morePlus = [
  // ========== DISCOVERY / CHOOSING ==========
  [
    'question' => "Comment choisir un bon artisan ?",
    'answer'   => "Compare la note/avis, les photos de réalisations, la ville couverte et le budget indiqué. Envoie un devis clair (photos + description).",
    'aliases'  => json_encode(['comment choisir','bon artisan','quel artisan','best artisan']),
    'tags'     => 'choix,conseils,qualite',
  ],
  [
    'question' => "Puis-je contacter plusieurs artisans ?",
    'answer'   => "Oui. Tu peux envoyer plusieurs demandes de devis et comparer les propositions avant de confirmer.",
    'aliases'  => json_encode(['plusieurs devis','multi devis','contacter plusieurs']),
    'tags'     => 'devis,comparaison',
  ],
  [
    'question' => "Combien de devis puis-je envoyer ?",
    'answer'   => "Autant que nécessaire de façon raisonnable. Évite le spam et ferme les conversations inutiles.",
    'aliases'  => json_encode(['limite devis','nombre de devis','max devis']),
    'tags'     => 'devis,regles',
  ],
  [
    'question' => "Puis-je négocier le prix ?",
    'answer'   => "Oui, directement avec l’artisan dans la messagerie. Reste précis sur la portée des travaux.",
    'aliases'  => json_encode(['negocier','remise','baisser prix','discount']),
    'tags'     => 'prix,negociation',
  ],
  [
    'question' => "Qui fournit le matériel ?",
    'answer'   => "Au choix : toi, l’artisan, ou mixte. Précise-le dans la demande pour que le devis soit clair.",
    'aliases'  => json_encode(['fourniture','materiaux','qui achete','achat materiel']),
    'tags'     => 'materiel,devis',
  ],
  [
    'question' => "Le déplacement est-il facturé ?",
    'answer'   => "Selon l’artisan et la distance : inclus ou frais séparé. Confirme-le dans le devis avant d’accepter.",
    'aliases'  => json_encode(['frais deplacement','visite payante','transport']),
    'tags'     => 'deplacement,prix',
  ],
  [
    'question' => "Visite d’estimation payante ?",
    'answer'   => "Souvent incluse ou symbolique. Demande le coût exact à l’artisan avant la visite.",
    'aliases'  => json_encode(['devis sur place','estimation sur place','visite gratuite']),
    'tags'     => 'devis,estimation',
  ],
  [
    'question' => "Travaux garantis ?",
    'answer'   => "La garantie dépend de l’artisan et du type de travaux. Demande la durée/conditions dans le devis.",
    'aliases'  => json_encode(['garantie','sav','retour chantier','reprise']),
    'tags'     => 'qualite,garantie',
  ],
  [
    'question' => "Travail assuré / responsabilité ?",
    'answer'   => "7ERFA est une plateforme. Les travaux sont sous la responsabilité de l’artisan. Pose tes questions (assurance, responsabilité) dans la messagerie.",
    'aliases'  => json_encode(['assurance','responsable','accident chantier']),
    'tags'     => 'legal,responsabilite',
  ],

  // ========== BOOKING / PLANNING ==========
  [
    'question' => "Quel délai d’intervention ?",
    'answer'   => "Varie selon la charge de l’artisan. Indique ta date souhaitée ; il confirmera ses dispo.",
    'aliases'  => json_encode(['disponibilite quand','delai intervention','venir quand']),
    'tags'     => 'disponibilite,planning',
  ],
  [
    'question' => "Puis-je changer l’adresse après envoi ?",
    'answer'   => "Oui, en message privé avec l’artisan. Il mettra à jour le devis si besoin.",
    'aliases'  => json_encode(['modifier adresse','changer lieu','nouvelle adresse']),
    'tags'     => 'reservation,modification',
  ],
  [
    'question' => "Artisan ne vient pas",
    'answer'   => "Écris-lui dans la messagerie pour replanifier. Si besoin, signale le souci au chatbot.",
    'aliases'  => json_encode(['absent','pas venu','no show']),
    'tags'     => 'assistance,planning',
  ],
  [
    'question' => "Annuler après acceptation",
    'answer'   => "Préviens l’artisan dans la conversation. Respecte les conditions convenues ensemble.",
    'aliases'  => json_encode(['annulation apres accord','annuler apres validation']),
    'tags'     => 'annulation,conditions',
  ],

  // ========== MONEY / PAYMENT ==========
  [
    'question' => "Paiement en plusieurs fois ?",
    'answer'   => "Vois avec l’artisan (acompte/échéancier). La plateforme n’encaisse pas.",
    'aliases'  => json_encode(['payer en plusieurs','paiement fractionne','echeancier']),
    'tags'     => 'paiement,modalites',
  ],
  [
    'question' => "Chèque accepté ?",
    'answer'   => "Selon l’artisan. Demande son mode de paiement préféré (cash, virement, etc.).",
    'aliases'  => json_encode(['payer par cheque','cheque bancaire']),
    'tags'     => 'paiement,cheque',
  ],
  [
    'question' => "Pourboire",
    'answer'   => "Libre entre toi et l’artisan. La plateforme ne gère pas les pourboires.",
    'aliases'  => json_encode(['tip','bakchich','gratification']),
    'tags'     => 'paiement,divers',
  ],

  // ========== UI / SITE USAGE ==========
  [
    'question' => "Comment filtrer par budget ?",
    'answer'   => "Utilise « FILTRER » puis le menu « BUDGET ». Tu peux aussi préciser ton budget dans la demande.",
    'aliases'  => json_encode(['filtre budget','budget filtre','trier budget']),
    'tags'     => 'ui,filtre,prix',
  ],
  [
    'question' => "Trier par populaires ou récents",
    'answer'   => "Depuis la page Services, clique « TRIER PAR » pour changer l’ordre d’affichage.",
    'aliases'  => json_encode(['tri populaire','tri recent','classer services']),
    'tags'     => 'ui,tri',
  ],
  [
    'question' => "Changer de ville",
    'answer'   => "Dans la barre de recherche, choisis la ville désirée avant de lancer la recherche.",
    'aliases'  => json_encode(['modifier ville','autre ville','ville differente']),
    'tags'     => 'ui,filtre',
  ],
  [
    'question' => "Partager une fiche artisan",
    'answer'   => "Ouvre la fiche et partage l’URL à tes proches (WhatsApp, e-mail…).",
    'aliases'  => json_encode(['partager profil','envoyer lien artisan']),
    'tags'     => 'ui,partage',
  ],

  // ========== MESSAGING / MEDIA ==========
  [
    'question' => "Formats et taille des pièces jointes",
    'answer'   => "Photos JPG/PNG recommandées, ≤ 5 Mo/photo. Pour une vidéo, envoie un lien (Drive, etc.).",
    'aliases'  => json_encode(['type de fichier','taille max','format image']),
    'tags'     => 'media,upload',
  ],
  [
    'question' => "Supprimer une photo envoyée",
    'answer'   => "Écris à l’artisan pour l’ignorer ou renvoie une version corrigée avec précision.",
    'aliases'  => json_encode(['retirer photo','effacer image','supprimer piece jointe']),
    'tags'     => 'media,conversation',
  ],

  // ========== NOTIFS / COMPTE / RGPD ==========
  [
    'question' => "Recevoir des notifications par SMS ?",
    'answer'   => "Pour l’instant, notifications via le site/e-mail. Active-les dans ton navigateur.",
    'aliases'  => json_encode(['notif sms','sms notifications','alerte sms']),
    'tags'     => 'notifications,infos',
  ],
  [
    'question' => "Exporter mes données",
    'answer'   => "Demande-le via le chatbot ; nous traiterons ta requête conformément au RGPD.",
    'aliases'  => json_encode(['telecharger donnees','export data','rgpd export']),
    'tags'     => 'rgpd,donnees',
  ],
  [
    'question' => "Changer mon mot de passe",
    'answer'   => "Va sur « Login » → « Mot de passe oublié ? » ou via ton profil si tu es connecté.",
    'aliases'  => json_encode(['modifier mdp','reset mdp','changer password']),
    'tags'     => 'compte,mdp',
  ],

  // ========== SAFETY / TIPS ==========
  [
    'question' => "Conseils pour une bonne demande",
    'answer'   => "Décris la surface, l’état, les contraintes, ajoute 1–5 photos et une date/budget indicatifs.",
    'aliases'  => json_encode(['bien formuler','astuces demande','meilleure demande']),
    'tags'     => 'conseils,devis',
  ],
  [
    'question' => "Nettoyage après travaux",
    'answer'   => "À confirmer avec l’artisan : basique inclus, nettoyage approfondi = service de nettoyage.",
    'aliases'  => json_encode(['menage apres','nettoyage chantier','proprete']),
    'tags'     => 'travaux,nettoyage',
  ],
  [
    'question' => "Aide pendant Ramadan / jours fériés",
    'answer'   => "Les horaires peuvent changer. Indique tes créneaux ; l’artisan confirmera.",
    'aliases'  => json_encode(['ramadan horaires','feries','aid']),
    'tags'     => 'planning,horaires',
  ],

  // ========== TROUBLESHOOTING (plus) ==========
  [
    'question' => "Bouton Envoyer grisé",
    'answer'   => "Assure-toi d’être connecté et que le message n’est pas vide. Recharge la page si besoin.",
    'aliases'  => json_encode(['envoyer bloque','message ne part pas','bouton inactif']),
    'tags'     => 'tech,ui',
  ],
  [
    'question' => "Site lent",
    'answer'   => "Réessaie en navigation privée, ferme les onglets lourds et vérifie ta connexion.",
    'aliases'  => json_encode(['lent','ralenti','chargement long']),
    'tags'     => 'tech,perf',
  ],
  [
    'question' => "Erreur serveur",
    'answer'   => "Désolé 🙏. Recharge la page. Si ça persiste, dis « erreur serveur » au chatbot pour alerter l’équipe.",
    'aliases'  => json_encode(['erreur 500','bug serveur','server error']),
    'tags'     => 'tech,bug',
  ],

  // ========== EXTRA SMALL TALK ==========
  [
    'question' => "Bonjour, 7ERFA",
    'answer'   => "Bonjour 👋 ! Dis-moi ce dont tu as besoin (devis, réservation, prix, paiement…).",
    'aliases'  => json_encode(['hey 7erfa','salut 7erfa','salam 7erfa']),
    'tags'     => 'smalltalk,greeting',
  ],
  [
    'question' => "Merci beaucoup 7ERFA",
    'answer'   => "Avec plaisir 🙌. Reviens quand tu veux si tu as d’autres questions.",
    'aliases'  => json_encode(['choukran bezaf','thanks 7erfa','merci 7erfa']),
    'tags'     => 'smalltalk',
  ],
];
$rows = array_merge($rows, $more, $morePlus);

// 4) Add timestamps
$now  = now();
$rows = array_map(fn($r) => $r + ['created_at'=>$now,'updated_at'=>$now], $rows);

// 5) SAVE (single upsert, once, at the end)
DB::table('faqs')->upsert($rows, ['question']);

}
}