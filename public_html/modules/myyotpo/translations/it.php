<?php
/**
 * myyotpo -- Yotpo Integration Module for PrestaShop
 *
 * @author    Amar Amoretti <amar@yaoki.academy>
 * @copyright 2026 Amar Amoretti -- https://yaoki.academy
 * @license   Non-Commercial (see LICENSE-NC.md)
 *
 * @version   1.4.7
 */
global $_MODULE;
$_MODULE = [];

/* ===== myyotpo.php ===== */
$_MODULE['<{myyotpo}prestashop>myyotpo_12a09acb4329d269af740832ddb8dd4b'] = 'Il mio Yotpo';
$_MODULE['<{myyotpo}prestashop>myyotpo_4b11f44e4651bb0b2329592305ecbf3a'] = 'Il modulo recensioni #1 per PMI. Genera recensioni belle e affidabili per il tuo negozio.';
$_MODULE['<{myyotpo}prestashop>myyotpo_7d8a3db0a45499847bde87582a2682b9'] = 'Imposta API Key e Secret Token per far funzionare correttamente il modulo Yotpo.';
$_MODULE['<{myyotpo}prestashop>myyotpo_5547c05a607e322580c444074285cdd6'] = 'Yotpo necessita dell\'estensione PHP Curl. Abilitala per usare il modulo.';
$_MODULE['<{myyotpo}prestashop>myyotpo_2896ea9a384ba36e7fd35dabf3f75737'] = 'Versione minima richiesta per il modulo Yotpo: PrestaShop 1.7';
$_MODULE['<{myyotpo}prestashop>myyotpo_6cf2d2366e21da698a3615283f582af1'] = 'Impossibile eliminare il tab AdminYotpo obsoleto %d';
$_MODULE['<{myyotpo}prestashop>myyotpo_46a9f45fa4e1970c4d78ea4274ef1278'] = 'Mail After Purchase';
$_MODULE['<{myyotpo}prestashop>myyotpo_78ef27f88220dd48ef1e1dce6cac783e'] = 'Impossibile creare il tab "AdminYotpoMap"';
$_MODULE['<{myyotpo}prestashop>myyotpo_445d446dbb60f2e0e8f9a4e49f30c467'] = 'Impossibile caricare il tab "MyYotpo"';
$_MODULE['<{myyotpo}prestashop>myyotpo_4ee44241617a34c104c76d6883aa05d3'] = 'Inserisci un indirizzo email valido';
$_MODULE['<{myyotpo}prestashop>myyotpo_82c7fd48bcdfa47995cb13a91c84c52f'] = 'La password deve essere di almeno 6 caratteri';
$_MODULE['<{myyotpo}prestashop>myyotpo_5d1ecc9c2430e61a47fb7c96db74ea3e'] = 'Le password non coincidono';
$_MODULE['<{myyotpo}prestashop>myyotpo_d36e7a8b72aab326fab5461011c60533'] = 'Il nome è mancante o non valido';
$_MODULE['<{myyotpo}prestashop>myyotpo_a1d11f0c167629d356bc2cbdbbf9950f'] = 'L\'email non è valida';
$_MODULE['<{myyotpo}prestashop>myyotpo_992615191bca1c8ae5543878d65c1cf7'] = '[Impostazioni]: API Key mancante';
$_MODULE['<{myyotpo}prestashop>myyotpo_7e94689e5cff6f21a9c8257acf093b9c'] = '[Impostazioni]: Inserisci il Secret Token';
$_MODULE['<{myyotpo}prestashop>myyotpo_014210de7013f51e6ac1429789e958dc'] = '[Impostazioni]: Codice lingua non corretto';
$_MODULE['<{myyotpo}prestashop>myyotpo_b45bd08dca70b6acc195356b0af95027'] = '[Impostazioni]: Account ID deve essere un valore intero';
$_MODULE['<{myyotpo}prestashop>myyotpo_624e8297f82ca36b6288de7b78d27dd6'] = '[Impostazioni]: La versione API deve essere v1 o v3';
$_MODULE['<{myyotpo}prestashop>myyotpo_e1564f4126fbe24ce2efd20db3018692'] = '[Ordini passati]: Devi impostare app key e secret token per inviare ordini passati';
$_MODULE['<{myyotpo}prestashop>myyotpo_c888438d14855d7d96a2724ee9c306bd'] = 'Impostazioni aggiornate';
$_MODULE['<{myyotpo}prestashop>myyotpo_d4cab003823e02064f50d7d0cb782171'] = 'Ordini passati inviati con successo';
$_MODULE['<{myyotpo}prestashop>myyotpo_c310cd7efce146a521c01f87dff3389f'] = 'Errore durante l\'invio della mail post-acquisto. ';
$_MODULE['<{myyotpo}prestashop>myyotpo_c44c308d1049a0f8b350de503bb0f226'] = 'Avvio Mail After Purchase per ordine: %s, nuovo stato: %s';
$_MODULE['<{myyotpo}prestashop>myyotpo_fd1073b8412b79246030e82b922df1ac'] = 'Tentativo di invio Mail After Purchase per ordine: %s, nuovo stato: %s';
$_MODULE['<{myyotpo}prestashop>myyotpo_9251c38b2860c79e6e1642e2e5ba01ed'] = 'Risposta Mail After Purchase: %s';
$_MODULE['<{myyotpo}prestashop>myyotpo_a51e41f6453951e4615f3669b7e9ef1c'] = 'Errore nella mail post-acquisto per ordine: %s, codice risposta: %s';
$_MODULE['<{myyotpo}prestashop>myyotpo_248e6e1b611b1cc24404df78febb4903'] = 'Eccezione Yotpo MAP per ordine %s: %s';
$_MODULE['<{myyotpo}prestashop>myyotpo_6d12d27d6a533c1f193aeae5f9d8172c'] = 'Mail After Purchase annullata per ordine: %s perché lo stato %s non è tra %s';

/* ===== classes/FormBuilder.php ===== */
$_MODULE['<{myyotpo}prestashop>formbuilder_ed4c2a13a62a140f8f268c2895837970'] = 'Benvenuto in Yotpo';
$_MODULE['<{myyotpo}prestashop>formbuilder_ce8ae9da5b7cd6c3df2929543a9af92d'] = 'Email';
$_MODULE['<{myyotpo}prestashop>formbuilder_62083071c45d7264c539f729367be122'] = 'Il tuo indirizzo email per l\'account Yotpo.';
$_MODULE['<{myyotpo}prestashop>formbuilder_630058029627ce58e7571e7a5b6ec591'] = 'Nome Completo';
$_MODULE['<{myyotpo}prestashop>formbuilder_678668b9861cf167a81c55e44cf77c9a'] = 'Il tuo nome e cognome.';
$_MODULE['<{myyotpo}prestashop>formbuilder_dc647eb65e6711e155375218212b3964'] = 'Password';
$_MODULE['<{myyotpo}prestashop>formbuilder_4a4944e80b86aea851d8ff8063e8fce7'] = 'Scegli una password sicura (min. 6 caratteri).';
$_MODULE['<{myyotpo}prestashop>formbuilder_887f7db126221fe60d18c895d41dc8f6'] = 'Conferma Password';
$_MODULE['<{myyotpo}prestashop>formbuilder_fb64edcfe504c16ab48e1f02e7b5d8a8'] = 'Re-inserisci la password.';
$_MODULE['<{myyotpo}prestashop>formbuilder_739405e73cc9f2e323506440d0883734'] = 'Crea Account';
$_MODULE['<{myyotpo}prestashop>formbuilder_babc29a1aa6da0a0b5f4f0bc5a614397'] = 'Lo trovi nella configurazione del tuo profilo in';
$_MODULE['<{myyotpo}prestashop>formbuilder_cec2ab5f5e872165e2fadfe47ad6caf5'] = 'Impostazioni API';
$_MODULE['<{myyotpo}prestashop>formbuilder_a77af868c98529c6851c8c858db21f39'] = 'Collega il tuo negozio a Yotpo. Ottieni le credenziali da';
$_MODULE['<{myyotpo}prestashop>formbuilder_7759f0ceb5c4305020d9aa5cfbd3ed23'] = 'Impostazioni Generali.';
$_MODULE['<{myyotpo}prestashop>formbuilder_351a2eb8764e19b9e565e8a355469e70'] = 'Account ID';
$_MODULE['<{myyotpo}prestashop>formbuilder_d876ff8da67c3731ae25d8335a4168b4'] = 'API Key';
$_MODULE['<{myyotpo}prestashop>formbuilder_1ddec0f92f297e937bdf409977df0c02'] = 'API Secret';
$_MODULE['<{myyotpo}prestashop>formbuilder_a7384ed09a8bc2d8b230cb202c7614a5'] = 'Versione API';
$_MODULE['<{myyotpo}prestashop>formbuilder_49f5237fe879e34a58fb25baaad49962'] = 'v1 (Legacy) funziona con tutte le versioni di PrestaShop. v3 (Core API) richiede PrestaShop 8+ e un account Yotpo abilitato per v3.';
$_MODULE['<{myyotpo}prestashop>formbuilder_951cfb94bce19fdd877e24ccfec144b9'] = 'Lingua Predefinita';
$_MODULE['<{myyotpo}prestashop>formbuilder_bed6f593adad5201f03ce17236ef2d33'] = 'Lingua di fallback usata quando la lingua del visitatore non è supportata da Yotpo.';
$_MODULE['<{myyotpo}prestashop>formbuilder_c9cc8cce247e49bae79f15173ce97354'] = 'Salva';
$_MODULE['<{myyotpo}prestashop>formbuilder_f15c1cae7882448b3fb0404682e17e61'] = 'Contenuti';
$_MODULE['<{myyotpo}prestashop>formbuilder_7479ad102cb2e07d3238a449b022fd5e'] = 'Configura i trigger per le recensioni e le funzionalità community.';
$_MODULE['<{myyotpo}prestashop>formbuilder_aaac01181c231afe40cd0123e78530ac'] = 'Trigger Mail-After-Purchase';
$_MODULE['<{myyotpo}prestashop>formbuilder_12d53ced859f5e97e972c4c5d5b80143'] = 'Seleziona gli stati dell\'ordine che attiveranno l\'invito alla recensione via email.';
$_MODULE['<{myyotpo}prestashop>formbuilder_5b8fe4dfbb6cc7f53f2bef9a0563c21d'] = 'Community Q&A';
$_MODULE['<{myyotpo}prestashop>formbuilder_acfb82c41d4a0b8531612aa999d8b029'] = 'Abilita le domande e risposte della community sulle pagine prodotto.';
$_MODULE['<{myyotpo}prestashop>formbuilder_b9987a246a537f4fe86f1f2e3d10dbdb'] = 'Visualizzazione';
$_MODULE['<{myyotpo}prestashop>formbuilder_5f95bfc6ba37577d1856b35a315b78dc'] = 'Scegli dove e come mostrare recensioni, valutazioni e badge nel tuo negozio.';
$_MODULE['<{myyotpo}prestashop>formbuilder_ad1d592bb160c36b04f3feb5bb2240dc'] = 'Widget Recensioni';
$_MODULE['<{myyotpo}prestashop>formbuilder_16db1c3006623248f0fd13b44f764ec9'] = 'Mostra il widget principale delle recensioni nel footer della pagina prodotto.';
$_MODULE['<{myyotpo}prestashop>formbuilder_24dbbdf4ebb5c9019eac8f65135fc1cc'] = 'Tab Recensioni Fluttuante';
$_MODULE['<{myyotpo}prestashop>formbuilder_4c5e08b24b334c0f4004b3ef609c5344'] = 'Mostra un tab fluttuante delle recensioni sul lato della pagina.';
$_MODULE['<{myyotpo}prestashop>formbuilder_2b758ef18a99347f7c3f5cb2370ccb2b'] = 'Valutazione (Pagina Prodotto)';
$_MODULE['<{myyotpo}prestashop>formbuilder_357330b7ebf7ea632e647042a9010953'] = 'Mostra la valutazione a stelle nella pagina dettaglio prodotto.';
$_MODULE['<{myyotpo}prestashop>formbuilder_7a43c62bca323e8a771f71f11c490240'] = 'Valutazione (Categoria/Ricerca)';
$_MODULE['<{myyotpo}prestashop>formbuilder_1018c889cd1bb2ff56b6c36622e29ae8'] = 'Mostra la valutazione a stelle negli elenchi prodotti, categorie e risultati ricerca.';
$_MODULE['<{myyotpo}prestashop>formbuilder_5e2fdd1d193e35a7a378766a4a0aa33f'] = 'Widget Prodotti Top';
$_MODULE['<{myyotpo}prestashop>formbuilder_9df52ebd70c9aacdf6710ad15cc68c41'] = 'Mostra un widget laterale con i prodotti più votati.';
$_MODULE['<{myyotpo}prestashop>formbuilder_2da645a664dbbb0f7490ba6d6eba013d'] = 'Widget Recensioni Recenti';
$_MODULE['<{myyotpo}prestashop>formbuilder_3a38d83dcc70c7c57c5612ebe157e644'] = 'Mostra un widget laterale con i prodotti recensiti di recente.';
$_MODULE['<{myyotpo}prestashop>formbuilder_743f628263e2c80226ad669efaa76d4f'] = 'Badge Sito';
$_MODULE['<{myyotpo}prestashop>formbuilder_47577efebd1e610b25cd8a7d5fa055b4'] = 'Mostra il badge Yotpo nel footer.';
$_MODULE['<{myyotpo}prestashop>formbuilder_7146a60667b422e69fd050fe1df6859a'] = 'Schema';
$_MODULE['<{myyotpo}prestashop>formbuilder_80fc5119f9b0aa0a6a287c4aa957a0f8'] = 'Abilita i dati strutturati per aiutare i motori di ricerca a comprendere i tuoi contenuti.';
$_MODULE['<{myyotpo}prestashop>formbuilder_19e128fa11bbb15bb039971a8b219b87'] = 'Schema Prodotto';
$_MODULE['<{myyotpo}prestashop>formbuilder_537c69480beccf02747f26f582690a66'] = 'Aggiunge dati strutturati Product alle pagine prodotto.';
$_MODULE['<{myyotpo}prestashop>formbuilder_93545dd9ff1c160c955865e5e43d50bc'] = 'Schema Negozio';
$_MODULE['<{myyotpo}prestashop>formbuilder_fc249790517b99a20a33efb7578c5214'] = 'Aggiunge dati strutturati LocalBusiness al tuo negozio.';
$_MODULE['<{myyotpo}prestashop>formbuilder_c7d2efb33606374d74c1388a601701c6'] = 'Ordini Passati';
$_MODULE['<{myyotpo}prestashop>formbuilder_0a0406d59029fb133bb42963d5f483b4'] = 'Invia inviti a recensire per ordini precedenti all\'installazione del modulo.';
$_MODULE['<{myyotpo}prestashop>formbuilder_e7a5026e1c5d3d991884bd08f26b4e66'] = 'Giorni indietro';
$_MODULE['<{myyotpo}prestashop>formbuilder_37acf477b4eb18a04ad410061ffd15ba'] = 'Includi ordini fino a questo numero di giorni fa.';
$_MODULE['<{myyotpo}prestashop>formbuilder_38aaa073549931074a5f1f24a09f2c8f'] = 'Max ordini';
$_MODULE['<{myyotpo}prestashop>formbuilder_9a7f4b8e2f75da4369a0dd1da1a820f8'] = 'Numero massimo di ordini passati da processare.';
$_MODULE['<{myyotpo}prestashop>formbuilder_1300769d8d72fc8218b40772f1c25efc'] = 'Dimensione batch';
$_MODULE['<{myyotpo}prestashop>formbuilder_55d0028222bdb2e5e6d5b364db0554df'] = 'Numero di ordini inviati per richiesta API.';
$_MODULE['<{myyotpo}prestashop>formbuilder_ee9d1b5b2a9dc1f431635c107472e130'] = 'Invia ordini passati';

/* ===== classes/MyYotpoLanguage.php ===== */
$_MODULE['<{myyotpo}prestashop>myyotpolanguage_272ccb8592bafde0baf1dedce0fd3ac2'] = 'Arabo';
$_MODULE['<{myyotpo}prestashop>myyotpolanguage_60bb3bcc6ff535428a38f76f1059b2d2'] = 'Bulgaro';
$_MODULE['<{myyotpo}prestashop>myyotpolanguage_0c1be09bad2acaa2fa315b88abda8a32'] = 'Croato';
$_MODULE['<{myyotpo}prestashop>myyotpolanguage_83ff4480cdf2900ae83bf30d95774d76'] = 'Ceco';
$_MODULE['<{myyotpo}prestashop>myyotpolanguage_7bc6f150ce738db3d21cbe0b75aea027'] = 'Danese';
$_MODULE['<{myyotpo}prestashop>myyotpolanguage_68bf367e228f45ba83cb8831a5ee6447'] = 'Olandese';
$_MODULE['<{myyotpo}prestashop>myyotpolanguage_78463a384a5aa4fad5fa73e2f506ecfc'] = 'Inglese';
$_MODULE['<{myyotpo}prestashop>myyotpolanguage_762bd7c24c56df061ce2bcc26bc18d17'] = 'Estone-estonia';
$_MODULE['<{myyotpo}prestashop>myyotpolanguage_9ae099fd082267fa2f2f85664a4f74dc'] = 'Finlandese';
$_MODULE['<{myyotpo}prestashop>myyotpolanguage_ad225f707802ba118c22987186dd38e8'] = 'Francese';
$_MODULE['<{myyotpo}prestashop>myyotpolanguage_86bc3115eb4e9873ac96904a4a68e19e'] = 'Tedesco';
$_MODULE['<{myyotpo}prestashop>myyotpolanguage_0aafa497807d5ac9b509656bd13b5283'] = 'Greco';
$_MODULE['<{myyotpo}prestashop>myyotpolanguage_7b86112ec6401fd8f06ab5251d1a68fe'] = 'Ungherese';
$_MODULE['<{myyotpo}prestashop>myyotpolanguage_4be8e06d27bca7e1828f2fa9a49ca985'] = 'Italiano';
$_MODULE['<{myyotpo}prestashop>myyotpolanguage_f32ced6a9ba164c4b3c047fd1d7c882e'] = 'Giapponese';
$_MODULE['<{myyotpo}prestashop>myyotpolanguage_04f605836f660d879bf3fb2b3643d16b'] = 'Lituano';
$_MODULE['<{myyotpo}prestashop>myyotpolanguage_da550ca06bcacbd30b7c6ed32c864c70'] = 'Norvegese';
$_MODULE['<{myyotpo}prestashop>myyotpolanguage_8e26442ae58f248586da1ed4a2d0200d'] = 'Norvegese-bokmal';
$_MODULE['<{myyotpo}prestashop>myyotpolanguage_c730389bc8d99e59c867766babdd48b5'] = 'Polacco';
$_MODULE['<{myyotpo}prestashop>myyotpolanguage_30e32c7c4cf434e9c75e60c14c442541'] = 'Portoghese';
$_MODULE['<{myyotpo}prestashop>myyotpolanguage_00706aaa3950bef83e1a5efb9ea03273'] = 'Portoghese-Portogallo';
$_MODULE['<{myyotpo}prestashop>myyotpolanguage_efa7394ecaa7fc7076a9da13a77236b8'] = 'Rumeno';
$_MODULE['<{myyotpo}prestashop>myyotpolanguage_deba6920e70615401385fe1fb5a379ec'] = 'Russo';
$_MODULE['<{myyotpo}prestashop>myyotpolanguage_77c301eb680fac74e5ea68672e7861a2'] = 'Serbo-latino';
$_MODULE['<{myyotpo}prestashop>myyotpolanguage_9accc467b159e7ce158e53209c0cde2a'] = 'Slovacco';
$_MODULE['<{myyotpo}prestashop>myyotpolanguage_6e9970eac6ca16e34a8eac50070c49ce'] = 'Sloveno';
$_MODULE['<{myyotpo}prestashop>myyotpolanguage_cb5480c32e71778852b08ae1e8712775'] = 'Spagnolo';
$_MODULE['<{myyotpo}prestashop>myyotpolanguage_41171a0fcd362ce98b5f0f11398713b6'] = 'Svedese';
$_MODULE['<{myyotpo}prestashop>myyotpolanguage_bee58a7604a9b9092e116239e96fbb11'] = 'Taiwanese-Mandarino';
$_MODULE['<{myyotpo}prestashop>myyotpolanguage_43ddc789bcea4177a14791f6c9a03b28'] = 'Tailandese';
$_MODULE['<{myyotpo}prestashop>myyotpolanguage_c1612bbdebfa45467e8ab814e08daff1'] = 'Turco';
$_MODULE['<{myyotpo}prestashop>myyotpolanguage_7b80fae85640c16cdb0261bef0c27636'] = 'Vietnamita';

/* ===== controllers/admin/AdminYotpoMap.php ===== */
$_MODULE['<{myyotpo}prestashop>adminyotpomap_f2a6c498fb90ee345d997f888fce3b18'] = 'Elimina';
$_MODULE['<{myyotpo}prestashop>adminyotpomap_cbb5776ca8b89c8293678dd0f5f6b111'] = 'Eliminare gli ordini selezionati?';
$_MODULE['<{myyotpo}prestashop>adminyotpomap_8dd3857cf665ec993675dfa427008164'] = 'ID Ordine';
$_MODULE['<{myyotpo}prestashop>adminyotpomap_490aa6e856ccf208a054389e47ce0d06'] = 'ID';
$_MODULE['<{myyotpo}prestashop>adminyotpomap_559e7ca805230fc80e3644f87bb3994d'] = 'Data ordine';
$_MODULE['<{myyotpo}prestashop>adminyotpomap_39b4602e11eb8dc275ca42121890883b'] = 'Email utente';
$_MODULE['<{myyotpo}prestashop>adminyotpomap_987dce661afca3372aa3e05702fb1d06'] = 'Nome utente';
$_MODULE['<{myyotpo}prestashop>adminyotpomap_df644ae155e79abf54175bd15d75f363'] = 'Nome prodotto';
$_MODULE['<{myyotpo}prestashop>adminyotpomap_7d1bbf73af0ba293da32e2fb86e4d768'] = 'SKU prodotto';
$_MODULE['<{myyotpo}prestashop>adminyotpomap_9d2680138cc4698f7fc3440496ffaa68'] = 'Descrizione prodotto';
$_MODULE['<{myyotpo}prestashop>adminyotpomap_5f2b9345f9bbd74079b99d6fcf461408'] = 'Creato il';
$_MODULE['<{myyotpo}prestashop>adminyotpomap_c005b26855b5b5722f5fc7da089d0815'] = 'Recensioni Sito';
$_MODULE['<{myyotpo}prestashop>adminyotpomap_74dcb1cec50854d2f880279f3dd19da9'] = 'recensioni';
$_MODULE['<{myyotpo}prestashop>adminyotpomap_068f80c7519d0528fb08e82137a72131'] = 'Prodotti';
$_MODULE['<{myyotpo}prestashop>adminyotpomap_96b0141273eabab320119c467cdcaf17'] = 'Totale';
$_MODULE['<{myyotpo}prestashop>adminyotpomap_cf731abb256b7ef57923352f5c6dd77d'] = 'Si è verificato un errore durante l\'eliminazione dell\'elemento %s';

/* ===== views/templates/admin/help.tpl ===== */
$_MODULE['<{myyotpo}prestashop>help_6bc7fc3b4568fc3f2eb722f3405d8091'] = 'Yotpo semplifica la generazione di bellissime recensioni per i tuoi prodotti. Queste a loro volta portano a vendite più alte e clienti più soddisfatti.';
$_MODULE['<{myyotpo}prestashop>help_4d3d769b812b6faa6b76e1a8abaece2d'] = 'Attivo';
$_MODULE['<{myyotpo}prestashop>help_49a8d82d527c6fa03b88caf70144cba1'] = 'Aumenta il tasso di conversione';
$_MODULE['<{myyotpo}prestashop>help_08290c705ce6b65e095f026884b1152e'] = 'Multi lingua';
$_MODULE['<{myyotpo}prestashop>help_ca4b55a79cfd022c27bc31bf9e49730c'] = 'Per sempre gratuito';
$_MODULE['<{myyotpo}prestashop>help_08b82bf7f3882537162b434d77522ce4'] = 'Aumenta l\'engagement sociale';
$_MODULE['<{myyotpo}prestashop>help_2cf594fe68df69f4fe57cbfdf519d8bf'] = 'Installazione plug &amp; play';
$_MODULE['<{myyotpo}prestashop>help_318af72ec08ac66fa95e9923f5ddf23e'] = 'Personalizzazione totale';
$_MODULE['<{myyotpo}prestashop>help_84d8597e122da89abedbec9ee9ce848d'] = 'Analisi avanzate';
$_MODULE['<{myyotpo}prestashop>help_a804ed9c3a7d5ed0235db822e1a9ba3b'] = 'Capacitò SEO';

/* ===== views/templates/admin/modal.tpl ===== */
$_MODULE['<{myyotpo}prestashop>modal_2fdfd506efea08144c0794c32ca8250a'] = 'Crea un account';
$_MODULE['<{myyotpo}prestashop>modal_08314cba91637854994a93831bc67314'] = 'Verifica Installazione';
$_MODULE['<{myyotpo}prestashop>modal_d67850bd126f070221dcfd5fa6317043'] = 'Registrati';
$_MODULE['<{myyotpo}prestashop>modal_d3d2e617335f08df83599665eef8a418'] = 'Chiudi';
$_MODULE['<{myyotpo}prestashop>modal_edda66b4f6845014eec69fb8f51ad851'] = 'Verifica che tutti gli hook richiesti siano registrati correttamente. Clicca il pulsante di aggiornamento accanto a qualsiasi hook inattivo per registrarlo.';
$_MODULE['<{myyotpo}prestashop>modal_c76a5e84e4bdee527e274ea30c680d79'] = 'attivo';
$_MODULE['<{myyotpo}prestashop>modal_19d3894f53ce79c3f836f26cf8a3be3b'] = 'inattivo';

/* ===== views/templates/hook/widget.tpl ===== */
$_MODULE['<{myyotpo}prestashop>widget_f5b7ff77e0d8d34404425850e9c8218a'] = 'Prodotti Più Votati';
$_MODULE['<{myyotpo}prestashop>widget_a3fd0e32f2524f39626e6071d4ceaeed'] = 'Recensioni Recenti';

/* ===== views/templates/front/testimonials.tpl ===== */
$_MODULE['<{myyotpo}prestashop>testimonials_85aef675c21c28dce065e95c3adccd42'] = 'Testimonianze Clienti';
