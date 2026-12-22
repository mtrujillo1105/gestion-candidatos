<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        if (! User::where('email', 'test@example.com')->exists()) {
            User::factory()->create([
                'name' => 'Test User',
                'email' => 'test@example.com',
            ]);
        }

        $this->call([
            UsuarioMartinSeeder::class,
            EstadoSeguimientoSeeder::class,
            AreaSeeder::class,
            EspecialidadSeeder::class,
            JoaoSotoSeeder::class,
            ManuelUrbinaSeeder::class,
            RenzoDonayreSeeder::class,
            VictorBeltranSeeder::class,
            JoelRamosSeeder::class,
            DiegoJulcaSeeder::class,
            GabrielaMooreSeeder::class,
            JhonSulcaSeeder::class,
            CarlosPachecoSeeder::class,
            JuanCuriSeeder::class,
            WilliamOriaSeeder::class,
            FernandoCabanillasSeeder::class,
            MarcoFeijooSeeder::class,
            AbrilSanchezSeeder::class,
            LuisHoyosSeeder::class,
            DarwinVenturaSeeder::class,
            LuisFelixSeeder::class,
            PabloCadenaSeeder::class,
            SegundoCruzSeeder::class,
            RubenHuasupomaSeeder::class,
            BrunoFloresSeeder::class,
            AndyRamosSeeder::class,
            JeanpierreAldazabalSeeder::class,
            PaolaGuerreroSeeder::class,
            RuthOrtizSeeder::class,
            JonathanLazaroSeeder::class,
            LadyLlanosSeeder::class,
            IsaisBerroteranSeeder::class,
            JhoswarQuispeSeeder::class,
            LarissaGalindoSeeder::class,
            MaritzaVaniniSeeder::class,
            RubiCulquiSeeder::class,
            EvelynHuertasSeeder::class,
            DavidCheroSeeder::class,
            GeraldCrispinSeeder::class,
            FrancescaRodriguezSeeder::class,
            GonzaloMoreanoSeeder::class,
            HansBermudezSeeder::class,
            LuzMariaCastilloSeeder::class,
            MayraFloresSeeder::class,
            RominaMirandaSeeder::class,
            YomiraSolierSeeder::class,
            JorgeGuardaminoSeeder::class,
            CarlosAstuvilcaSeeder::class,
            AbdelSilvaSeeder::class,
            KiaraAbantoSeeder::class,
            KarinaPonceSeeder::class,
            IsraelFloresSeeder::class,
            AdrianoPerezSeeder::class,
            AndreaCormanSeeder::class,
            BetzyMunguiaSeeder::class,
            CristhianRamirezSeeder::class,
            ChristopherPuyenSeeder::class,
            AriatnaSolisSeeder::class,
            CarolGarciaSeeder::class,
            JeannetteAriasSeeder::class,
            GreciaRojasSeeder::class,
            GladysSilvaSeeder::class,
            AnitaGomezSeeder::class,
            AlvaroChalaSeeder::class,
            PieroRodriguezSeeder::class,
            LuisSanchezSeeder::class,
            LuisSacoVertizSeeder::class,
            CesarTorresSeeder::class,
            CristinaLozanoSeeder::class,
            CarlosHuanaySeeder::class,
            HenrriQuinoSeeder::class,
            PamelaTorresSeeder::class,
            KemerlySalazarSeeder::class,
            FernandoTrejoSeeder::class,
            BrayanQuispeSeeder::class,
            AdrianPaibaSeeder::class,
            JeanPaulYactayoSeeder::class,
            DennisGamarraSeeder::class,
            RosaCruzaleguiSeeder::class,
            AngelaRomeroSeeder::class,
            ThaliaMuguerzaSeeder::class,
            RocioObregonSeeder::class,
            MarioSimpeSeeder::class,
            MarcelinoMazaSeeder::class,
            LuciaBugarinSeeder::class,
            LesliArenasSeeder::class,
            FernandoMarquezSeeder::class,
            CamilaNunezSeeder::class,
            EmmanuelCarneroSeeder::class,
            DiegoRubioSeeder::class,
            ElizabethQuispeSeeder::class,
            AlejandroCruzSeeder::class,
            TrabajoSeeder::class,
            TrabajoCandidatosSeeder::class,
        ]);
    }
}
