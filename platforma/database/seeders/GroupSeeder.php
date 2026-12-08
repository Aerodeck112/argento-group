<?php

namespace Database\Seeders;

use App\Models\Claim;
use App\Models\Company;
use App\Models\Location;
use App\Models\RfqRoute;
use App\Models\Technology;
use Illuminate\Database\Seeder;

/**
 * Datele grupului: companiile din hub, tehnologiile, cine execută ce, rutele RFQ și registrul afirmațiilor.
 *
 * Toate afirmațiile pornesc „nevalidat”: provin din site-ul vechi (captura din 08.12.2026) sau din brief,
 * nu dintr-o confirmare a fabricii. Nu apar public până nu le aprobă un responsabil în admin (Afirmații).
 * Seeder-ul este idempotent: nu suprascrie ce a fost editat în admin.
 */
class GroupSeeder extends Seeder
{
    private const ARHIVA = 'arhiva/2026-12-08-captura-publica';

    private const OWNER = 'Responsabil tehnic grup (de numit)';

    public function run(): void
    {
        if (Company::exists()) {
            $this->command?->warn('Datele grupului există deja – GroupSeeder nu suprascrie.');

            return;
        }
        $review = now()->addMonths(3)->toDateString();
        $claim = function (string $key, string $statement, string $source, ?string $url = null, ?string $value = null, ?string $unit = null, ?string $notes = null) use ($review): Claim {
            return Claim::create([
                'key' => $key, 'statement' => $statement, 'value' => $value, 'unit' => $unit,
                'source_label' => $source, 'source_url' => $url, 'owner_name' => self::OWNER,
                'status' => 'nevalidat', 'review_due_at' => $review, 'notes' => $notes,
            ]);
        };
        $old = 'Site-ul vechi argento-group.com, '.self::ARHIVA;

        // --- Companii ---------------------------------------------------------------------------------------
        $simex = Company::create([
            'key' => 'grup-simex', 'name' => 'Grup Simex', 'legal_name' => 'GRUP SIMEX SRL', 'cui' => '14953210',
            'website' => null, 'rfq_email' => 'contact@argentometal.ro', 'phone' => null,
            'is_published' => true, 'in_hub' => true, 'sort' => 10,
            'i18n' => [
                'ro' => ['role' => 'Prelucrări mecanice și producție de piese', 'summary' => 'Strunjire, frezare, electroeroziune și așchiere. Compania de bază a grupului.'],
                'en' => ['role' => 'Machining and parts production', 'summary' => 'Turning, milling, EDM and cutting. The group\'s founding company.'],
                'de' => ['role' => 'Zerspanung und Teilefertigung', 'summary' => 'Drehen, Fräsen, Erodieren und Zerspanung. Das Stammunternehmen der Gruppe.'],
                'hu' => ['role' => 'Forgácsolás és alkatrészgyártás', 'summary' => 'Esztergálás, marás, szikraforgácsolás és forgácsolás. A csoport alapító vállalata.'],
                'bg' => ['role' => 'Механична обработка и производство на детайли', 'summary' => 'Струговане, фрезоване, електроерозия и рязане. Основната компания на групата.'],
                'it' => ['role' => 'Lavorazioni meccaniche e produzione di pezzi', 'summary' => 'Tornitura, fresatura, elettroerosione e asportazione di truciolo. L\'azienda fondatrice del gruppo.'],
                'fr' => ['role' => 'Usinage et production de pièces', 'summary' => 'Tournage, fraisage, électroérosion et usinage par enlèvement de copeaux. L\'entreprise fondatrice du groupe.'],
            ],
        ]);
        $fepo = Company::create([
            'key' => 'fepo', 'name' => 'FEPO', 'legal_name' => null, 'cui' => null,
            'website' => 'https://fepo.ro/', 'rfq_email' => null, 'phone' => null,
            'is_published' => true, 'in_hub' => true, 'sort' => 20,
            'i18n' => [
                'ro' => ['role' => 'Inginerie, scule, ștanțe și matrițe', 'summary' => 'Proiectarea și construcția sculelor de ștanțare. Rolul exact în grup este în curs de documentare.'],
                'en' => ['role' => 'Engineering, tooling, dies', 'summary' => 'Design and construction of stamping tools. Its exact role in the group is being documented.'],
                'de' => ['role' => 'Engineering, Werkzeug- und Stanzwerkzeugbau', 'summary' => 'Konstruktion und Bau von Stanzwerkzeugen. Die genaue Rolle in der Gruppe wird dokumentiert.'],
                'hu' => ['role' => 'Mérnöki szolgáltatás, szerszámgyártás', 'summary' => 'Sajtolószerszámok tervezése és gyártása. A csoporton belüli pontos szerepe dokumentálás alatt áll.'],
                'bg' => ['role' => 'Инженеринг, инструменти, щанци', 'summary' => 'Проектиране и изработка на щанцови инструменти. Точната роля в групата се документира.'],
                'it' => ['role' => 'Ingegneria, attrezzature, stampi', 'summary' => 'Progettazione e costruzione di stampi di tranciatura. Il ruolo esatto nel gruppo è in fase di documentazione.'],
                'fr' => ['role' => 'Ingénierie, outillage, outils de presse', 'summary' => 'Conception et fabrication d\'outils de découpage. Son rôle exact dans le groupe est en cours de documentation.'],
            ],
        ]);
        $elgarom = Company::create([
            'key' => 'elgarom', 'name' => 'ELGAROM', 'legal_name' => null, 'cui' => null,
            'website' => 'https://elgarom.ro/', 'rfq_email' => 'vanzari@elgarom.ro', 'phone' => '+40 752 144 291',
            'is_published' => true, 'in_hub' => true, 'sort' => 30,
            'i18n' => [
                'ro' => ['role' => 'Zincare electrolitică', 'summary' => 'Zincare electrolitică slab acidă, pe dispozitive și în tamburi, cu pasivare.'],
                'en' => ['role' => 'Electrolytic zinc plating', 'summary' => 'Weak-acid electrolytic zinc plating, rack and barrel, with passivation.'],
                'de' => ['role' => 'Galvanische Verzinkung', 'summary' => 'Schwach saure galvanische Verzinkung, Gestell- und Trommelware, mit Passivierung.'],
                'hu' => ['role' => 'Galvanikus horganyzás', 'summary' => 'Gyengén savas galvanikus horganyzás, függesztve és dobban, passziválással.'],
                'bg' => ['role' => 'Електролитно поцинковане', 'summary' => 'Слабокисело електролитно поцинковане, на окачване и в барабан, с пасивиране.'],
                'it' => ['role' => 'Zincatura elettrolitica', 'summary' => 'Zincatura elettrolitica in bagno debolmente acido, a telaio e a rotobarile, con passivazione.'],
                'fr' => ['role' => 'Zingage électrolytique', 'summary' => 'Zingage électrolytique en bain faiblement acide, à l\'attache et au tonneau, avec passivation.'],
            ],
        ]);

        Location::create(['company_id' => $simex->id, 'name' => 'Nazna', 'city' => 'Nazna', 'county' => 'Mureș', 'country' => 'RO',
            'claim_id' => $claim('locatie.grup-simex.nazna', 'Grup Simex are sediul în Nazna, județul Mureș.', 'Registrul comerțului (CUI 14953210), verificat în faza de inventar', null)->id]);
        Location::create(['company_id' => $elgarom->id, 'name' => 'Târgu Mureș', 'street' => 'Str. Barajului nr. 3', 'city' => 'Târgu Mureș', 'county' => 'Mureș', 'country' => 'RO',
            'claim_id' => $claim('locatie.elgarom.barajului', 'Linia de zincare ELGAROM se află pe Str. Barajului nr. 3, Târgu Mureș.', 'Site-ul elgarom.ro (platforma Elgarom)', 'https://elgarom.ro/contact')->id]);

        // --- Registrul afirmațiilor (din site-ul vechi și din brief) ----------------------------------------
        $claim('grup.structura', 'ARGENTO GROUP reunește Grup Simex (compania de bază), FEPO și ELGAROM.', $old.'/texte/www.argento-group.com/grupsimex.txt', 'https://www.argento-group.com/grupsimex',
            notes: 'Pagina veche spune „Argento-Group este parte dintr-un grup de firme format din GrupSimex SRL, firma de bază, alături de FEPO și Elgarom”. De confirmat formularea juridică (grup de firme, nu holding).');
        $claim('grup.vechime', 'Peste 20 de ani de experiență în producția de elemente ștanțate și componente metalice.', $old.'/texte/www.argento-group.com/despre-noi.txt', 'https://www.argento-group.com/despre-noi', '20', 'ani',
            notes: 'Fraza veche era atribuită „Argento Metal”. De stabilit compania și anul de început.');
        $claim('grup.iso', 'Certificări ISO 9001, ISO 14001 și ISO 45001, emise de SYSTEMA România.', $old.'/texte/www.argento-group.com/index.txt', 'https://www.argento-group.com/',
            notes: 'Pentru fiecare certificat: titular (care companie), domeniu, organism, număr și valabilitate. Fără aceste date nu se publică.');
        $claim('grup.laborator', 'Control al calității și laborator de testare.', $old.'/texte/www.argento-group.com/grupsimex.txt', 'https://www.argento-group.com/grupsimex',
            notes: 'De precizat ce laborator (ELGAROM are laborator chimic confirmat; pentru piese ștanțate: ce mijloace de măsurare).');
        $claim('stantare.prese', 'Prese pentru ștanțare progresivă între 63 și 315 tf.', 'Brief-ul proiectului (docs/BRIEF.md), valoare de validat', null, '63–315', 'tf',
            notes: 'De completat lista preselor (producător, model, forță, masă, cursă, avans bandă) și compania care le deține.');
        $claim('stantare.lot-proba', 'Fiecare reper nou trece printr-un lot de probă aprobat de client înainte de serie.', $old.'/texte/www.argento-group.com/stantare-argento-group.txt', 'https://www.argento-group.com/stantare-argento-group',
            notes: 'Pagina veche: „Pe baza lotului de probă, stabilim ultimele amănunte conform cerințelor tale.”');
        $claim('stantare.proiectare-interna', 'Ștanțele progresive sunt proiectate și construite în grup.', 'Site-ul vechi fepo.ro (inginerie, scule, ștanțe și matrițe) și argento-group.com/stante-proiectare-productie', 'https://www.argento-group.com/stante-proiectare-productie',
            notes: 'De confirmat care companie proiectează (FEPO?) și care construiește sculele.');
        $claim('stantare.sectoare-vizate', 'Sectoare vizate: industria auto, construcții, mașini agricole, echipamente electrice.', $old.'/texte/www.argento-group.com/index.txt', 'https://www.argento-group.com/',
            notes: 'Sectoare VIZATE, nu experiență demonstrată. Experiența se publică doar prin proiecte documentate, cu acordul clientului.');
        $claim('zincare.gabarit', 'Gabarit maxim pe dispozitiv la zincare.', 'CONFLICT: argento-group.com spune 1950 × 1000 × 450 mm; elgarom.ro spune 1900 × 1200 × 450 mm', 'https://www.argento-group.com/zincare-electrolitica', null, 'mm',
            notes: 'Valorile se contrazic. De măsurat/confirmat de ELGAROM înainte de orice publicare.');
        $claim('zincare.tambur', 'Încărcare maximă în tambur: 100 kg de piese.', $old.'/texte/www.argento-group.com/zincare-electrolitica.txt și elgarom.ro (aceeași valoare)', 'https://www.argento-group.com/zincare-electrolitica', '100', 'kg');

        // --- Tehnologii -----------------------------------------------------------------------------------
        $stamping = require database_path('content/stantare-progresiva.php');
        $techs = [
            ['stantare-progresiva', 'stantare_progresiva', $stamping, true, false, true, 10],
            ['proiectare-stante', 'proiectare_stante', ['ro' => ['slug' => 'proiectare-stante', 'title' => 'Proiectare și construcție ștanțe']], false, false, false, 20],
            ['productie-piese', 'productie_piese', ['ro' => ['slug' => 'productie-piese-metalice', 'title' => 'Producție de piese metalice în serie']], false, false, false, 30],
            ['zincare-electrolitica', 'zincare_electrolitica', ['ro' => ['slug' => 'zincare-electrolitica', 'title' => 'Zincare electrolitică']], false, true, false, 40],
            ['prelucrari-cnc', 'prelucrari_cnc', ['ro' => ['slug' => 'prelucrari-cnc', 'title' => 'Prelucrări CNC: strunjire și frezare']], false, false, false, 50],
            ['electroeroziune', 'electroeroziune', ['ro' => ['slug' => 'electroeroziune', 'title' => 'Electroeroziune cu fir și cu electrod']], false, false, false, 60],
        ];
        $t = [];
        foreach ($techs as [$key, $process, $i18n, $demo, $finish, $published, $sort]) {
            $t[$process] = Technology::create(['key' => $key, 'process' => $process, 'i18n' => $i18n, 'has_demo' => $demo,
                'is_finish' => $finish, 'is_published' => $published, 'sort' => $sort]);
        }

        // Cine execută ce. Atribuirea ștanțării este provizorie: compania executantă nu e confirmată.
        $exec = function (Company $c, string $process, string $claimKey, string $statement, string $source) use ($t, $claim) {
            $c->technologies()->attach($t[$process]->id, ['role' => 'executant', 'claim_id' => $claim($claimKey, $statement, $source)->id]);
        };
        $exec($simex, 'stantare_progresiva', 'executant.stantare.grup-simex', 'Grup Simex execută ștanțarea progresivă a reperelor.', 'Presupunere de lucru: site-ul vechi nu numește compania executantă');
        $exec($simex, 'productie_piese', 'executant.productie.grup-simex', 'Grup Simex produce piese metalice în serie.', $old.'/texte/www.argento-group.com/grupsimex.txt');
        $exec($simex, 'prelucrari_cnc', 'executant.cnc.grup-simex', 'Grup Simex execută strunjire și frezare.', $old.'/texte/www.argento-group.com/grupsimex.txt');
        $exec($simex, 'electroeroziune', 'executant.edm.grup-simex', 'Grup Simex execută electroeroziune.', $old.'/texte/www.argento-group.com/grupsimex.txt');
        $exec($fepo, 'proiectare_stante', 'executant.proiectare.fepo', 'FEPO proiectează și construiește ștanțe și matrițe de deformare la rece.', 'Site-ul vechi fepo.ro (meta: inginerie, fabricarea sculelor, construcția de ștanțe și matrițe)');
        $exec($elgarom, 'zincare_electrolitica', 'executant.zincare.elgarom', 'ELGAROM execută zincarea electrolitică.', 'Platforma elgarom.ro');

        // --- Rute RFQ: cea mai specifică rută activă câștigă -----------------------------------------------
        // Responsabilul (user_id) se setează în admin după crearea conturilor; până atunci notificarea merge pe adresa rutei.
        RfqRoute::create(['technology_id' => null, 'company_id' => $simex->id, 'notify_email' => 'contact@argentometal.ro', 'priority' => 100]);
        RfqRoute::create(['technology_id' => $t['stantare_progresiva']->id, 'company_id' => $simex->id, 'notify_email' => 'contact@argentometal.ro', 'priority' => 100]);
        RfqRoute::create(['technology_id' => $t['productie_piese']->id, 'company_id' => $simex->id, 'notify_email' => 'contact@argentometal.ro', 'priority' => 100]);
        RfqRoute::create(['technology_id' => $t['prelucrari_cnc']->id, 'company_id' => $simex->id, 'notify_email' => 'contact@argentometal.ro', 'priority' => 100]);
        RfqRoute::create(['technology_id' => $t['electroeroziune']->id, 'company_id' => $simex->id, 'notify_email' => 'contact@argentometal.ro', 'priority' => 100]);
        // FEPO nu are încă o adresă confirmată pentru cereri: notificarea merge la destinatarii generali.
        RfqRoute::create(['technology_id' => $t['proiectare_stante']->id, 'company_id' => $fepo->id, 'notify_email' => null, 'priority' => 100]);
        // Cererile doar pentru zincare merg la ELGAROM (brief: un client care cere doar zincare ajunge la ELGAROM).
        RfqRoute::create(['technology_id' => $t['zincare_electrolitica']->id, 'company_id' => $elgarom->id, 'notify_email' => 'vanzari@elgarom.ro', 'priority' => 100]);
    }
}
