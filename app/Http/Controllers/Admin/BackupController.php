<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class BackupController extends Controller
{
    /**
     * Menampilkan halaman backup.
     */
    public function index()
    {
        $backupPath = storage_path('app/backups');

        if (!File::exists($backupPath)) {
            File::makeDirectory(
                $backupPath,
                0755,
                true
            );
        }

        $files = File::files($backupPath);

        return view(
            'admin.backup.index',
            compact('files')
        );
    }


    /**
     * Membuat backup database.
     */
    public function backup()
    {
        $backupPath = storage_path('app/backups');

        if (!File::exists($backupPath)) {
            File::makeDirectory(
                $backupPath,
                0755,
                true
            );
        }

        $filename =
            'backup_sipmas_' .
            now()->format('Y-m-d_H-i-s') .
            '.sql';

        $filePath =
            $backupPath .
            DIRECTORY_SEPARATOR .
            $filename;


        $database =
            config('database.connections.mysql.database');

        $username =
            config('database.connections.mysql.username');

        $password =
            config('database.connections.mysql.password');

        $host =
            config('database.connections.mysql.host');

        $port =
            config('database.connections.mysql.port');


        /*
        |--------------------------------------------------------------------------
        | LOKASI MYSQLDUMP XAMPP
        |--------------------------------------------------------------------------
        */

        $mysqldump =
            'D:\\XAMPP\\mysql\\bin\\mysqldump.exe';


        if (!File::exists($mysqldump)) {

            return back()->with(
                'error',
                'File mysqldump.exe tidak ditemukan di D:\\XAMPP\\mysql\\bin.'
            );
        }


        $command =
            '"' . $mysqldump . '"' .
            ' --host=' . $host .
            ' --port=' . $port .
            ' --user=' . $username;


        if (!empty($password)) {

            $command .=
                ' --password=' . $password;
        }


        $command .=
            ' ' .
            $database .
            ' > "' .
            $filePath .
            '"';


        exec(
            $command,
            $output,
            $result
        );


        if (
            $result !== 0 ||
            !File::exists($filePath) ||
            File::size($filePath) === 0
        ) {

            if (File::exists($filePath)) {
                File::delete($filePath);
            }

            return back()->with(
                'error',
                'Backup database gagal dibuat.'
            );
        }


        return back()->with(
            'success',
            'Backup database berhasil dibuat.'
        );
    }


    /**
     * Download backup.
     */
    public function download($filename): BinaryFileResponse
    {
        $filename =
            basename($filename);

        $filePath =
            storage_path(
                'app/backups/' . $filename
            );


        if (!File::exists($filePath)) {

            abort(404);
        }


        return response()->download(
            $filePath
        );
    }


    /**
     * Restore database.
     */
    public function restore(Request $request)
    {
        $request->validate(
            [
                'backup_file' =>
                    'required|file|mimes:sql,txt',
            ],
            [
                'backup_file.required' =>
                    'File backup wajib dipilih.',

                'backup_file.file' =>
                    'File backup tidak valid.',

                'backup_file.mimes' =>
                    'File backup harus berformat SQL atau TXT.',
            ]
        );


        $file =
            $request->file('backup_file');


        $database =
            config('database.connections.mysql.database');

        $username =
            config('database.connections.mysql.username');

        $password =
            config('database.connections.mysql.password');

        $host =
            config('database.connections.mysql.host');

        $port =
            config('database.connections.mysql.port');


        /*
        |--------------------------------------------------------------------------
        | LOKASI MYSQL
        |--------------------------------------------------------------------------
        */

        $mysql =
            'D:\\XAMPP\\mysql\\bin\\mysql.exe';


        if (!File::exists($mysql)) {

            return back()->with(
                'error',
                'File mysql.exe tidak ditemukan di D:\\XAMPP\\mysql\\bin.'
            );
        }


        $tempPath =
            $file->getRealPath();


        $command =
            '"' . $mysql . '"' .
            ' --host=' . $host .
            ' --port=' . $port .
            ' --user=' . $username;


        if (!empty($password)) {

            $command .=
                ' --password=' . $password;
        }


        $command .=
            ' ' .
            $database .
            ' < "' .
            $tempPath .
            '"';


        exec(
            $command,
            $output,
            $result
        );


        if ($result !== 0) {

            return back()->with(
                'error',
                'Restore database gagal.'
            );
        }


        return back()->with(
            'success',
            'Database berhasil direstore.'
        );
    }


    /**
     * Menghapus file backup.
     */
    public function destroy($filename)
    {
        $filename =
            basename($filename);


        $filePath =
            storage_path(
                'app/backups/' . $filename
            );


        if (!File::exists($filePath)) {

            return back()->with(
                'error',
                'File backup tidak ditemukan.'
            );
        }


        File::delete(
            $filePath
        );


        return back()->with(
            'success',
            'File backup berhasil dihapus.'
        );
    }
}