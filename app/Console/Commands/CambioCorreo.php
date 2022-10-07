<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;
use Symfony\Component\Process\Process;

class CambioCorreo extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'change:email';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Cambia de email';
    public $counter = 0;

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $mails = ['sisinscripcion01@unsa.edu.pe',
                'sisinscripcion02@unsa.edu.pe',
                'sisinscripcion03@unsa.edu.pe',
                'sisinscripcion04@unsa.edu.pe',
                'sisinscripcion05@unsa.edu.pe',
                'sisinscripcion06@unsa.edu.pe',
                'sisinscripcion07@unsa.edu.pe',
                'sisinscripcion08@unsa.edu.pe',
                'sisinscripcion09@unsa.edu.pe',
                'sisinscripcion10@unsa.edu.pe',
                'sisinscripcion11@unsa.edu.pe',
                'sisinscripcion12@unsa.edu.pe',
                'sisinscripcion13@unsa.edu.pe',
                'sisinscripcion14@unsa.edu.pe',
                'sisinscripcion15@unsa.edu.pe',
                'sisinscripcion16@unsa.edu.pe',
                'sisinscripcion18@unsa.edu.pe',
                'sisinscripcion19@unsa.edu.pe',
                'sisinscripcion20@unsa.edu.pe',
                'sisinscripcion21@unsa.edu.pe',
                'sisinscripcion22@unsa.edu.pe',
                'sisinscripcion23@unsa.edu.pe',
                'sisinscripcion24@unsa.edu.pe'];
        
        $username = config('mail.mailers.smtp.username');
        //Log::info(config('mail.mailers.smtp.username'));

        switch ($username) {
            case 'sisinscripcion24@unsa.edu.pe':
                $this->setEnvironmentValue('MAIL_USERNAME', $mails[0]);
                $this->setEnvironmentValue('MAIL_PASSWORD', 'temporal2020!!');
                $this->setEnvironmentValue('MAIL_FROM_ADDRESS', $mails[0]);
                break;
            
            case 'sisinscripcion01@unsa.edu.pe':
                $this->setEnvironmentValue('MAIL_USERNAME', $mails[1]);
                $this->setEnvironmentValue('MAIL_PASSWORD', 'temporal2020!!');
                $this->setEnvironmentValue('MAIL_FROM_ADDRESS', $mails[1]);
                break;
            
            case 'sisinscripcion02@unsa.edu.pe':
                $this->setEnvironmentValue('MAIL_USERNAME', $mails[2]);
                $this->setEnvironmentValue('MAIL_PASSWORD', 'temporal2020!!');
                $this->setEnvironmentValue('MAIL_FROM_ADDRESS', $mails[2]);
                break;

            case 'sisinscripcion03@unsa.edu.pe':
                $this->setEnvironmentValue('MAIL_USERNAME', $mails[3]);
                $this->setEnvironmentValue('MAIL_PASSWORD', 'temporal2020!!');
                $this->setEnvironmentValue('MAIL_FROM_ADDRESS', $mails[3]);
                break;
            
            case 'sisinscripcion04@unsa.edu.pe':
                $this->setEnvironmentValue('MAIL_USERNAME', $mails[4]);
                $this->setEnvironmentValue('MAIL_PASSWORD', 'temporal2020!!');
                $this->setEnvironmentValue('MAIL_FROM_ADDRESS', $mails[4]);
                break;
            
            case 'sisinscripcion05@unsa.edu.pe':
                $this->setEnvironmentValue('MAIL_USERNAME', $mails[5]);
                $this->setEnvironmentValue('MAIL_PASSWORD', 'temporal2020!!');
                $this->setEnvironmentValue('MAIL_FROM_ADDRESS', $mails[5]);
                break;

            case 'sisinscripcion06@unsa.edu.pe':
                $this->setEnvironmentValue('MAIL_USERNAME', $mails[6]);
                $this->setEnvironmentValue('MAIL_PASSWORD', 'temporal2020!!');
                $this->setEnvironmentValue('MAIL_FROM_ADDRESS', $mails[6]);
                break;

            case 'sisinscripcion07@unsa.edu.pe':
                $this->setEnvironmentValue('MAIL_USERNAME', $mails[7]);
                $this->setEnvironmentValue('MAIL_PASSWORD', 'temporal2020!!');
                $this->setEnvironmentValue('MAIL_FROM_ADDRESS', $mails[7]);
                break;

            case 'sisinscripcion08@unsa.edu.pe':
                $this->setEnvironmentValue('MAIL_USERNAME', $mails[8]);
                $this->setEnvironmentValue('MAIL_PASSWORD', 'temporal2020!!');
                $this->setEnvironmentValue('MAIL_FROM_ADDRESS', $mails[8]);
                break;

            case 'sisinscripcion09@unsa.edu.pe':
                $this->setEnvironmentValue('MAIL_USERNAME', $mails[9]);
                $this->setEnvironmentValue('MAIL_PASSWORD', 'temporal2020!!');
                $this->setEnvironmentValue('MAIL_FROM_ADDRESS', $mails[9]);
                break;

            case 'sisinscripcion10@unsa.edu.pe':
                $this->setEnvironmentValue('MAIL_USERNAME', $mails[10]);
                $this->setEnvironmentValue('MAIL_PASSWORD', 'temporal2020!!');
                $this->setEnvironmentValue('MAIL_FROM_ADDRESS', $mails[10]);
                break;

            case 'sisinscripcion11@unsa.edu.pe':
                $this->setEnvironmentValue('MAIL_USERNAME', $mails[11]);
                $this->setEnvironmentValue('MAIL_PASSWORD', 'temporal2020!!');
                $this->setEnvironmentValue('MAIL_FROM_ADDRESS', $mails[11]);
                break;

            case 'sisinscripcion12@unsa.edu.pe':
                $this->setEnvironmentValue('MAIL_USERNAME', $mails[12]);
                $this->setEnvironmentValue('MAIL_PASSWORD', 'temporal2020!!');
                $this->setEnvironmentValue('MAIL_FROM_ADDRESS', $mails[12]);
                break;

            case 'sisinscripcion13@unsa.edu.pe':
                $this->setEnvironmentValue('MAIL_USERNAME', $mails[13]);
                $this->setEnvironmentValue('MAIL_PASSWORD', 'temporal2020!!');
                $this->setEnvironmentValue('MAIL_FROM_ADDRESS', $mails[13]);
                break;

            case 'sisinscripcion14@unsa.edu.pe':
                $this->setEnvironmentValue('MAIL_USERNAME', $mails[14]);
                $this->setEnvironmentValue('MAIL_PASSWORD', 'temporal2020!!');
                $this->setEnvironmentValue('MAIL_FROM_ADDRESS', $mails[14]);
                break;

            case 'sisinscripcion15@unsa.edu.pe':
                $this->setEnvironmentValue('MAIL_USERNAME', $mails[15]);
                $this->setEnvironmentValue('MAIL_PASSWORD', 'temporal2020!!');
                $this->setEnvironmentValue('MAIL_FROM_ADDRESS', $mails[15]);
                break;

            case 'sisinscripcion16@unsa.edu.pe':
                $this->setEnvironmentValue('MAIL_USERNAME', $mails[16]);
                $this->setEnvironmentValue('MAIL_PASSWORD', 'temporal2020!!');
                $this->setEnvironmentValue('MAIL_FROM_ADDRESS', $mails[16]);
                break;

            case 'sisinscripcion18@unsa.edu.pe':
                $this->setEnvironmentValue('MAIL_USERNAME', $mails[18]);
                $this->setEnvironmentValue('MAIL_PASSWORD', 'temporal2020!!');
                $this->setEnvironmentValue('MAIL_FROM_ADDRESS', $mails[18]);
                break;

            case 'sisinscripcion19@unsa.edu.pe':
                $this->setEnvironmentValue('MAIL_USERNAME', $mails[19]);
                $this->setEnvironmentValue('MAIL_PASSWORD', 'temporal2020!!');
                $this->setEnvironmentValue('MAIL_FROM_ADDRESS', $mails[19]);
                break;

            case 'sisinscripcion20@unsa.edu.pe':
                $this->setEnvironmentValue('MAIL_USERNAME', $mails[20]);
                $this->setEnvironmentValue('MAIL_PASSWORD', 'temporal2020!!');
                $this->setEnvironmentValue('MAIL_FROM_ADDRESS', $mails[20]);
                break;

            case 'sisinscripcion21@unsa.edu.pe':
                $this->setEnvironmentValue('MAIL_USERNAME', $mails[21]);
                $this->setEnvironmentValue('MAIL_PASSWORD', 'temporal2020!!');
                $this->setEnvironmentValue('MAIL_FROM_ADDRESS', $mails[21]);
                break;

            case 'sisinscripcion22@unsa.edu.pe':
                $this->setEnvironmentValue('MAIL_USERNAME', $mails[22]);
                $this->setEnvironmentValue('MAIL_PASSWORD', 'temporal2020!!');
                $this->setEnvironmentValue('MAIL_FROM_ADDRESS', $mails[22]);
                break;

            case 'sisinscripcion23@unsa.edu.pe':
                $this->setEnvironmentValue('MAIL_USERNAME', $mails[23]);
                $this->setEnvironmentValue('MAIL_PASSWORD', 'temporal2020!!');
                $this->setEnvironmentValue('MAIL_FROM_ADDRESS', $mails[23]);
                break;

            default:
                $this->setEnvironmentValue('MAIL_USERNAME', $mails[0]);
                $this->setEnvironmentValue('MAIL_PASSWORD', 'temporal2020!!');
                $this->setEnvironmentValue('MAIL_FROM_ADDRESS', $mails[0]);
                break;
        }


        //Artisan::call("infyom:scaffold", ['name' => $request['name'], '--fieldsFile' => 'public/Product.json']);
        //Artisan::call("key:generate");
        Artisan::call("optimize");
        //Artisan::call("queue:work");
        Artisan::call("route:clear");
        //Artisan::call("queue:restart");
        $process = new Process(['supervisorctl', 'restart', 'all']);
        $process->run();        
        
        return 0;
    }

    private function setEnvironmentValue($envKey, $envValue)
    {
        $envFile = app()->environmentFilePath();
        $str = file_get_contents($envFile);

        $str .= "\n"; // In case the searched variable is in the last line without \n
        $keyPosition = strpos($str, "{$envKey}=");
        $endOfLinePosition = strpos($str, PHP_EOL, $keyPosition);
        $oldLine = substr($str, $keyPosition, $endOfLinePosition - $keyPosition);
        $str = str_replace($oldLine, "{$envKey}={$envValue}", $str);
        $str = substr($str, 0, -1);

        $fp = fopen($envFile, 'w');
        fwrite($fp, $str);
        fclose($fp);
    }
}
