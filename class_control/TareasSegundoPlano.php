<?php

/** Clase para manejar procesos en segundo plano
 **/

error_reporting(E_ALL);
class TareasSegundoPlano
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function run($command, $idsession, $metadatos, $outputFile = '/dev/null')
    {
        $final_command = sprintf(
            '%s > %s 2>&1 & echo $!',
            $command,
            $outputFile
        );
        //var_dump($final_command);
        $pid = shell_exec($final_command);
        //var_dump($pid);
        $query = $this->db->conn->prepare('insert into background_processes(command,status,progress,pid,outputfile,idsession,metadatos,finicio) values (?,?,?,?,?,?,?,now())');
        $this->db->conn->Execute(
            $query,
            array( htmlspecialchars($command),
                   'true',
                   0,
                   $pid,
                   $outputFile,
                   $idsession,
                   $metadatos
            )
        );
    }
    public function updateProcess()
    {
        // $this->db->conn->debug = true;
        $query = $this->db->conn->prepare('select pid,idsession,outputfile from background_processes where status=true');
        $result = $this->db->conn->Execute($query);
        $updateQueryStatus = $this->db->conn->prepare('update background_processes set status=? where idsession=?');
        $updateQueryProgress = $this->db->conn->prepare('update background_processes set progress=? where idsession=?');
        while (!$result->EOF) {
            $state = $this::isRunning($result->fields['PID']);
            if ($state) {
                $progress = $this::progress($result->fields['PID'], $result->fields['OUTPUTFILE']);
                $resultUpdate = $this->db->conn->Execute(
                    $updateQueryProgress,
                    array(
                         $progress,
                         $result->fields['IDSESSION']
                    )
                );
            } else {
                $resultUpdate = $this->db->conn->Execute(
                    $updateQueryStatus,
                    array(
                         $state ? 'true' : 'false',
                         $result->fields['IDSESSION']
                    )
                );
            }
            $result->moveNext();
        }
        $this->db->conn->debug = false;
    }
    public static function isRunning($pid)
    {
        try {
            $result = shell_exec(sprintf('ps %d', $pid));
            //var_dump($result);
            if (count(preg_split("/\n/", $result)) > 2) {
                return true;
            }
        } catch (Exception $e) {
            var_dump($e);
        }
        return false;
    }
    public static function progress($pid, $outputFile)
    {
        try {
            $result = shell_exec(sprintf('ps %d', $pid));
            if (count(preg_split("/\n/", $result)) > 2) {
                $comando = sprintf('tail -n 1 %s', $outputFile);
                $resultOutput = shell_exec($comando);
                //echo $resultOutput;
                //return $resultOutput;
                return 0;
            }
        } catch (Exception $e) {
            var_dump($e);
        }

        return 0;
    }

    public function getPid()
    {
        return $this->pid;
    }
}
