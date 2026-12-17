<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Employee;

class EmployeeSeeder extends Seeder
{
    public function run(): void
    {
        $employees = [
            ['matricule' => '004178', 'full_name' => 'AFIF Soukaina'],
            ['matricule' => '005849', 'full_name' => 'CHAFIK Fatima Zahra'],
            ['matricule' => '006954', 'full_name' => 'AZZI Imane'],
            ['matricule' => '007398', 'full_name' => 'ZRAIDI Khadija'],
            ['matricule' => '007604', 'full_name' => 'EL GAASS Safaa'],
            ['matricule' => '007691', 'full_name' => 'ERRACHDY Raja'],
            ['matricule' => '007714', 'full_name' => 'SAADI Fatima  Ezzahrae'],
            ['matricule' => '007831', 'full_name' => 'ZAIED Maria'],
            ['matricule' => '008223', 'full_name' => 'IKNIOUANE Hicham'],
            ['matricule' => '008231', 'full_name' => 'EL HARKOUSSE Mohammed'],
            ['matricule' => '008399', 'full_name' => 'HAKKAL Wissal'],
            ['matricule' => '008656', 'full_name' => 'ANAJAR LATIFA'],
            ['matricule' => '008724', 'full_name' => 'MAQBOUL Ayoub'],
            ['matricule' => '008837', 'full_name' => 'KAMNOUSS Yaacoub'],
            ['matricule' => '008864', 'full_name' => 'KORCHI ADIL'],
            ['matricule' => '009171', 'full_name' => 'HARQOUS Ayoub'],
            ['matricule' => '009223', 'full_name' => 'BOUIH Khalid'],
            ['matricule' => '009243', 'full_name' => 'ELHAMDAOUI Marieme'],
            ['matricule' => '009244', 'full_name' => 'ARROUB Imane'],
            ['matricule' => '009405', 'full_name' => 'EL KHACHFI Rajaa'],
            ['matricule' => '009452', 'full_name' => 'BENAKKA Imad'],
            ['matricule' => '009480', 'full_name' => 'FADDOUL Mehdi'],
            ['matricule' => '009488', 'full_name' => 'LABYAD MOHAMMED'],
            ['matricule' => '009504', 'full_name' => 'ZGHAIDA Zouhair'],
            ['matricule' => '009514', 'full_name' => 'ALAHYANE MOHAMMED'],
            ['matricule' => '009527', 'full_name' => 'KRIKIBA CHAIMAE'],
            ['matricule' => '009540', 'full_name' => 'BENCHIHEB SALMA'],
            ['matricule' => '009634', 'full_name' => 'MOKKAD CHAIMAE'],
            ['matricule' => '009637', 'full_name' => 'BAZZAZ AHLAM'],
            ['matricule' => '009638', 'full_name' => 'BEGBA SAFAE'],
            ['matricule' => '009680', 'full_name' => 'BENSAD MOUHSSINE'],
            ['matricule' => '009740', 'full_name' => 'LAKHDAR HIBA'],
            ['matricule' => '009744', 'full_name' => 'QRIMA MAROUA'],
            ['matricule' => '009745', 'full_name' => 'INERHMI SAMIA'],
            ['matricule' => '009752', 'full_name' => 'NASRY ISMAIL'],
            ['matricule' => '009904', 'full_name' => 'EL HABTI YASSINE'],
            ['matricule' => '010029', 'full_name' => 'NAK Ilham'],
            ['matricule' => '010036', 'full_name' => 'MAITIQ Abdellah'],
            ['matricule' => '010049', 'full_name' => 'JRAIDI BADAREDDINE'],
            ['matricule' => '010054', 'full_name' => 'RKHAILA ELMAHDI'],
            ['matricule' => '010102', 'full_name' => 'LEGUESSIR NAJLAA'],
            ['matricule' => '010191', 'full_name' => 'MAZOUZ AYOUB'],
            ['matricule' => '010196', 'full_name' => 'CHHAIBI SAFAA'],
            ['matricule' => '010198', 'full_name' => 'HADDOUNI OTMANE'],
            ['matricule' => '010201', 'full_name' => 'EL GAASS TARIQ'],
            ['matricule' => '010320', 'full_name' => 'ARAIBACH AYA'],
            ['matricule' => '010385', 'full_name' => 'ZELMATI SOUFIANE'],
            ['matricule' => '010386', 'full_name' => 'DAHANE EL MAJMOUA  MOHAMMED'],
            ['matricule' => '010442', 'full_name' => 'CHOKOUKOU  CHAIMAE'],
            ['matricule' => '010492', 'full_name' => 'CHAOUCH ILYASS'],
            ['matricule' => '010782', 'full_name' => 'EN NEJJARI  KHAWLA'],
            ['matricule' => '010800', 'full_name' => 'EL GHAZLANI  THAMI'],
            ['matricule' => '010817', 'full_name' => 'EL KOKHO IMANE'],
            ['matricule' => '010839', 'full_name' => 'YAHIA HAGUACHE'],
            ['matricule' => '010897', 'full_name' => 'ECHCHAIA AYMENE'],
            ['matricule' => '010935', 'full_name' => 'BAATOUT BILAL'],
        ];

        foreach ($employees as $employee) {
            Employee::updateOrCreate(
                ['matricule' => $employee['matricule']],
                ['full_name' => $employee['full_name']]
            );
        }
    }
}
