<?php
declare(strict_types=1);

use Migrations\BaseSeed;

/**
 * Generiše potpuno izmišljene podatke za razvoj i demo:
 * delatnosti, dva korisnika, naručioce, firme i tendere.
 *
 * Pokretanje (sa podrazumevanim brojem redova):
 *   docker compose exec web bin/cake seeds run --yes
 *
 * Veći broj redova (npr. za test performansi):
 *   docker compose exec -e SEED_COMPANIES=5000 -e SEED_TENDERS=100000 web bin/cake seeds run --yes --force
 *
 * UPOZORENJE: seed PRVO BRIŠE sve podatke u tabelama (users, industries,
 * companies, tenders, saved_searches). Namenjen je samo razvojnom okruženju.
 *
 * Svi nazivi firmi, naručilaca i tendera su izmišljeni. Gradovi su stvarni
 * samo da bi filter po gradu imao smisla. Podaci nemaju veze sa stvarnim
 * organizacijama.
 */
class InitialDataSeed extends BaseSeed
{
    private const DT = 'Y-m-d H:i:s';

    /** Grad => težina (veća težina = češće se bira). */
    private const CITIES = [
        'Beograd' => 35, 'Novi Sad' => 14, 'Niš' => 9, 'Kragujevac' => 7,
        'Subotica' => 4, 'Zrenjanin' => 3, 'Pančevo' => 3, 'Čačak' => 3,
        'Kruševac' => 3, 'Kraljevo' => 3, 'Smederevo' => 3, 'Leskovac' => 2,
        'Valjevo' => 2, 'Šabac' => 2, 'Užice' => 2, 'Sombor' => 2,
        'Požarevac' => 2, 'Vranje' => 2, 'Loznica' => 2, 'Novi Pazar' => 2,
    ];

    /** Šablon naziva naručioca => delatnost. */
    private const AUTHORITY_TYPES = [
        ['Gradska uprava %s', 'Javna uprava'],
        ['Dom zdravlja %s', 'Zdravstvo'],
        ['JKP Vodovod %s', 'Zaštita životne sredine'],
        ['JP za puteve %s', 'Saobraćaj i transport'],
    ];

    private const NAME_PREFIXES = [
        'Dunav', 'Morava', 'Sava', 'Tisa', 'Drina', 'Kolubara', 'Ibar', 'Mlava',
        'Timok', 'Nišava', 'Zlatibor', 'Kopaonik', 'Fruška', 'Avala', 'Tara',
        'Rtanj', 'Šumadija', 'Vojvodina', 'Banat', 'Bačka', 'Srem', 'Pomoravlje',
        'Podunavlje', 'Raška', 'Panonija', 'Balkan', 'Delta', 'Alfa', 'Omega',
        'Orion', 'Vega', 'Nova', 'Prima', 'Optima', 'Centar',
    ];

    private const STREETS = [
        'Kneza Miloša', 'Cara Lazara', 'Njegoševa', 'Vuka Karadžića', 'Svetog Save',
        'Nikole Pašića', 'Kralja Petra', 'Bulevar oslobođenja', 'Jovana Cvijića', 'Maršala Tita',
    ];

    private const GENERIC_SENTENCES = [
        'Ponude se podnose elektronski, uz svu traženu dokumentaciju.',
        'Kriterijum za dodelu ugovora je ekonomski najpovoljnija ponuda.',
        'Ponuđač mora da dokaže ispunjenost uslova za obavljanje delatnosti.',
        'Rok izvršenja ugovora je od 30 do 180 dana od potpisivanja.',
        'Dozvoljeno je podnošenje zajedničke ponude i ponude sa podizvođačima.',
        'Pitanja u vezi sa konkursnom dokumentacijom mogu se postaviti pisanim putem.',
        'Garantni rok za izvedene radove ili isporučena dobra ne može biti kraći od 12 meseci.',
        'Otvaranje ponuda održaće se javno, u prostorijama naručioca.',
    ];

    /** Delatnost => [reči za naziv firme, naslovi tendera]. */
    private const INDUSTRIES = [
        'Građevinarstvo' => [
            'names' => ['Gradnja', 'Inženjering', 'Visokogradnja', 'Niskogradnja', 'Put'],
            'titles' => ['Rekonstrukcija školske zgrade', 'Izgradnja pešačke staze', 'Adaptacija poslovnog prostora', 'Sanacija krova javne ustanove', 'Izgradnja kanalizacione mreže', 'Izgradnja sportske hale'],
        ],
        'Energetika' => [
            'names' => ['Energo', 'Elektro', 'Solar', 'Termo', 'Energija'],
            'titles' => ['Nabavka transformatora za trafostanicu', 'Postavljanje solarnih panela na javne objekte', 'Energetska sanacija zgrade', 'Nabavka električne energije za javne objekte', 'Rekonstrukcija javnog osvetljenja', 'Nabavka i ugradnja toplotnih pumpi'],
        ],
        'Informacione tehnologije' => [
            'names' => ['Soft', 'Sistemi', 'Digital', 'Tehnologije', 'Info'],
            'titles' => ['Nabavka računarske opreme', 'Razvoj informacionog sistema za e-upravu', 'Nabavka serverske opreme i licenci', 'Održavanje računarske mreže', 'Digitalizacija arhivske građe', 'Izrada veb portala javne ustanove'],
        ],
        'Poljoprivreda' => [
            'names' => ['Agro', 'Farm', 'Ratar', 'Žito', 'Voćar'],
            'titles' => ['Nabavka mehanizacije za poljoprivredna gazdinstva', 'Uređenje atarskih puteva', 'Nabavka veštačkog đubriva', 'Izgradnja sistema za navodnjavanje', 'Nabavka semena i sadnog materijala', 'Rekonstrukcija stočne pijace'],
        ],
        'Saobraćaj i transport' => [
            'names' => ['Trans', 'Prevoz', 'Auto', 'Logistika', 'Putnik'],
            'titles' => ['Nabavka autobusa za gradski prevoz', 'Održavanje i popravka lokalnih puteva', 'Horizontalna i vertikalna saobraćajna signalizacija', 'Nabavka vozila za komunalne potrebe', 'Rekonstrukcija autobuske stanice', 'Zimsko održavanje puteva'],
        ],
        'Zdravstvo' => [
            'names' => ['Med', 'Farm', 'Dijagnostika', 'Zdravlje', 'Lab'],
            'titles' => ['Nabavka medicinske opreme za dom zdravlja', 'Nabavka lekova i medicinskog potrošnog materijala', 'Nabavka sanitetskih vozila', 'Adaptacija ordinacije', 'Nabavka laboratorijskih reagenasa', 'Servisiranje rendgen aparata'],
        ],
        'Obrazovanje' => [
            'names' => ['Edu', 'Škola', 'Znanje', 'Obuka', 'Knjiga'],
            'titles' => ['Nabavka školskog nameštaja', 'Nabavka udžbenika i nastavnih sredstava', 'Prevoz učenika', 'Opremanje kabineta informatike', 'Nabavka namirnica za školsku kuhinju', 'Izgradnja vrtića'],
        ],
        'Prehrambena industrija' => [
            'names' => ['Food', 'Mlin', 'Pekara', 'Mleko', 'Prehrana'],
            'titles' => ['Nabavka brašna i pekarskih proizvoda', 'Nabavka mleka i mlečnih proizvoda', 'Nabavka voća i povrća za ustanove', 'Nabavka mesa i mesnih prerađevina', 'Nabavka opreme za industrijsku kuhinju', 'Nabavka ulja i začina'],
        ],
        'Metalska industrija' => [
            'names' => ['Metal', 'Čelik', 'Livnica', 'Mašine', 'Alat'],
            'titles' => ['Nabavka čeličnih profila i limova', 'Izrada metalnih konstrukcija', 'Nabavka alatnih mašina', 'Servis i održavanje industrijskih mašina', 'Nabavka cevi i fitinga', 'Izrada ograda i kapija'],
        ],
        'Turizam i ugostiteljstvo' => [
            'names' => ['Turs', 'Tour', 'Hotel', 'Putovanja', 'Resort'],
            'titles' => ['Izrada turističke signalizacije', 'Uređenje kupališta', 'Promotivni materijal za turističku organizaciju', 'Organizacija turističke manifestacije', 'Nabavka opreme za ugostiteljski objekat', 'Uređenje šetališta'],
        ],
        'Trgovina' => [
            'names' => ['Trade', 'Promet', 'Market', 'Komerc', 'Export'],
            'titles' => ['Nabavka kancelarijskog materijala', 'Nabavka higijenskih sredstava', 'Nabavka goriva za vozni park', 'Nabavka radne odeće i obuće', 'Nabavka kancelarijskog nameštaja', 'Nabavka potrošnog materijala za štampače'],
        ],
        'Telekomunikacije' => [
            'names' => ['Telekom', 'Net', 'Mreža', 'Link', 'Signal'],
            'titles' => ['Izgradnja optičke mreže', 'Nabavka telekomunikacione opreme', 'Usluge fiksne i mobilne telefonije', 'Postavljanje video nadzora', 'Nabavka radio-relejne opreme', 'Održavanje telefonske centrale'],
        ],
        'Zaštita životne sredine' => [
            'names' => ['Eko', 'Zeleno', 'Komunalac', 'Reciklaža', 'Voda'],
            'titles' => ['Nabavka kontejnera za komunalni otpad', 'Sanacija nelegalne deponije', 'Izrada projekta prečišćavanja otpadnih voda', 'Nabavka opreme za reciklažu', 'Uređenje zelenih površina', 'Merenje kvaliteta vazduha'],
        ],
        'Finansije i osiguranje' => [
            'names' => ['Fin', 'Invest', 'Revizija', 'Osiguranje', 'Kapital'],
            'titles' => ['Usluge osiguranja imovine i vozila', 'Usluge revizije finansijskih izveštaja', 'Usluge platnog prometa i bankarske usluge', 'Usluge računovodstva i knjigovodstva', 'Procena vrednosti nepokretnosti', 'Pravno savetovanje i zastupanje'],
        ],
        'Javna uprava' => [
            'names' => ['Servis', 'Konsalting', 'Biro', 'Usluge', 'Partner'],
            'titles' => ['Štampanje i uvez službenih dokumenata', 'Usluge obezbeđenja zgrade uprave', 'Usluge održavanja higijene u zgradi uprave', 'Nabavka službenih vozila', 'Obuka zaposlenih u javnoj upravi', 'Izrada strateškog plana razvoja'],
        ],
    ];

    public function run(): void
    {
        mt_srand(2026);

        $companiesCount = max(0, (int)(getenv('SEED_COMPANIES') ?: 2000));
        $tendersCount = max(0, (int)(getenv('SEED_TENDERS') ?: 10000));
        $now = new DateTimeImmutable('now');
        $nowStr = $now->format(self::DT);

        $this->resetTables();
        $industryIds = $this->seedIndustries();
        $this->seedUsers($nowStr);
        $authorities = $this->seedAuthorities($industryIds, $nowStr);
        $this->seedCompanies($companiesCount, count($authorities), $industryIds, $nowStr);
        $this->seedTenders($tendersCount, $authorities, $industryIds, $now);

        $this->say(sprintf(
            'Gotovo: %d delatnosti, %d naručilaca, %d firmi, %d tendera.',
            count($industryIds),
            count($authorities),
            $companiesCount,
            $tendersCount,
        ));
    }

    private function resetTables(): void
    {
        $this->execute('SET FOREIGN_KEY_CHECKS = 0');
        foreach (['saved_searches', 'tenders', 'companies', 'industries', 'users'] as $table) {
            $this->execute("TRUNCATE TABLE {$table}");
        }
        $this->execute('SET FOREIGN_KEY_CHECKS = 1');
    }

    /**
     * @return array<string, int> naziv delatnosti => id
     */
    private function seedIndustries(): array
    {
        $rows = [];
        $ids = [];
        $id = 1;
        foreach (array_keys(self::INDUSTRIES) as $name) {
            $rows[] = ['id' => $id, 'name' => $name, 'slug' => $this->slug($name)];
            $ids[$name] = $id;
            $id++;
        }
        $this->insert('industries', $rows);

        return $ids;
    }

    private function seedUsers(string $nowStr): void
    {
        // Samo za razvoj. Svi podaci su izmišljeni.
        $this->insert('users', [
            [
                'email' => 'admin@tenderradar.test',
                'password' => password_hash('Admin123!', PASSWORD_DEFAULT),
                'role' => 'admin',
                'created' => $nowStr,
                'modified' => $nowStr,
            ],
            [
                'email' => 'demo@tenderradar.test',
                'password' => password_hash('Demo123!', PASSWORD_DEFAULT),
                'role' => 'user',
                'created' => $nowStr,
                'modified' => $nowStr,
            ],
        ]);
    }

    /**
     * @param array<string, int> $industryIds
     * @return list<array{id:int, city:string, name:string}>
     */
    private function seedAuthorities(array $industryIds, string $nowStr): array
    {
        $rows = [];
        $authorities = [];
        $id = 1;
        foreach (array_keys(self::CITIES) as $city) {
            foreach (self::AUTHORITY_TYPES as [$template, $industryName]) {
                $name = sprintf($template, $city);
                $rows[] = [
                    'id' => $id,
                    'name' => $name,
                    'type' => 'authority',
                    'industry_id' => $industryIds[$industryName],
                    'city' => $city,
                    'address' => $this->pick(self::STREETS) . ' ' . mt_rand(1, 150),
                    'employees' => mt_rand(20, 400),
                    'website' => null,
                    'created' => $nowStr,
                    'modified' => $nowStr,
                ];
                $authorities[] = ['id' => $id, 'city' => $city, 'name' => $name];
                $id++;
            }
        }
        $this->insert('companies', $rows);

        return $authorities;
    }

    /**
     * @param array<string, int> $industryIds
     */
    private function seedCompanies(int $count, int $firstId, array $industryIds, string $nowStr): void
    {
        $industryNames = array_keys(self::INDUSTRIES);
        $buffer = [];
        for ($i = 1; $i <= $count; $i++) {
            $industryName = $this->pick($industryNames);
            $baseName = $this->pick(self::NAME_PREFIXES) . ' ' . $this->pick(self::INDUSTRIES[$industryName]['names']);
            $legalForm = mt_rand(1, 100) <= 85 ? 'd.o.o.' : 'a.d.';
            $buffer[] = [
                'id' => $firstId + $i,
                'name' => $baseName . ' ' . $legalForm,
                'type' => 'company',
                'industry_id' => $industryIds[$industryName],
                'city' => $this->pickCity(),
                'address' => $this->pick(self::STREETS) . ' ' . mt_rand(1, 150),
                'employees' => (int)round(exp(log(3) + mt_rand() / mt_getrandmax() * (log(1500) - log(3)))),
                // .example je rezervisan domen, ne vodi ni na jedan stvarni sajt
                'website' => 'https://www.' . $this->slug($baseName) . '.example',
                'created' => $nowStr,
                'modified' => $nowStr,
            ];
            if (count($buffer) >= 500) {
                $this->insert('companies', $buffer);
                $buffer = [];
            }
        }
        if ($buffer !== []) {
            $this->insert('companies', $buffer);
        }
    }

    /**
     * @param list<array{id:int, city:string, name:string}> $authorities
     * @param array<string, int> $industryIds
     */
    private function seedTenders(int $count, array $authorities, array $industryIds, DateTimeImmutable $now): void
    {
        $industryNames = array_keys(self::INDUSTRIES);
        $nowTs = $now->getTimestamp();
        $nowStr = $now->format(self::DT);
        $minLog = log(200000);
        $maxLog = log(500000000);
        $buffer = [];

        for ($i = 1; $i <= $count; $i++) {
            $authority = $this->pick($authorities);
            $industryName = $this->pick($industryNames);
            $title = $this->pick(self::INDUSTRIES[$industryName]['titles']) . ' – ' . $authority['city'];
            if (mt_rand(1, 4) === 1) {
                $title .= ' (partija ' . mt_rand(1, 5) . ')';
            }

            $publishedTs = $nowTs - mt_rand(0, 365 * 86400);
            $deadlineTs = $publishedTs + mt_rand(7, 45) * 86400;
            if ($deadlineTs > $nowTs) {
                $status = 'open';
            } else {
                $status = mt_rand(1, 100) <= 85 ? 'closed' : 'awarded';
            }

            $value = round(exp($minLog + mt_rand() / mt_getrandmax() * ($maxLog - $minLog)), -3);
            $description = sprintf(
                'Predmet nabavke: %s. Naručilac: %s. Mesto izvršenja: %s. %s %s',
                $title,
                $authority['name'],
                $authority['city'],
                $this->pick(self::GENERIC_SENTENCES),
                $this->pick(self::GENERIC_SENTENCES),
            );

            $published = gmdate(self::DT, $publishedTs);
            $buffer[] = [
                'title' => $title,
                'description' => $description,
                'contracting_authority_id' => $authority['id'],
                'industry_id' => $industryIds[$industryName],
                'city' => $authority['city'],
                'estimated_value' => sprintf('%.2f', $value),
                'currency' => 'RSD',
                'published_at' => $published,
                'deadline_at' => gmdate(self::DT, $deadlineTs),
                'status' => $status,
                'created' => $nowStr,
                'modified' => $nowStr,
            ];

            if (count($buffer) >= 500) {
                $this->insert('tenders', $buffer);
                $buffer = [];
                if ($i % 10000 === 0) {
                    $this->say("Tenderi: {$i} / {$count}");
                }
            }
        }
        if ($buffer !== []) {
            $this->insert('tenders', $buffer);
        }
    }

    private function pick(array $items): mixed
    {
        return $items[mt_rand(0, count($items) - 1)];
    }

    private function pickCity(): string
    {
        $total = array_sum(self::CITIES);
        $r = mt_rand(1, $total);
        $running = 0;
        foreach (self::CITIES as $city => $weight) {
            $running += $weight;
            if ($r <= $running) {
                return $city;
            }
        }

        return 'Beograd';
    }

    private function slug(string $text): string
    {
        $ascii = strtr($text, [
            'Š' => 'S', 'š' => 's', 'Đ' => 'Dj', 'đ' => 'dj',
            'Č' => 'C', 'č' => 'c', 'Ć' => 'C', 'ć' => 'c', 'Ž' => 'Z', 'ž' => 'z',
        ]);
        $slug = preg_replace('/[^a-z0-9]+/', '-', strtolower($ascii)) ?? '';

        return trim($slug, '-');
    }

    private function say(string $message): void
    {
        $io = $this->getIo();
        if ($io !== null) {
            $io->out($message);
        }
    }
}
