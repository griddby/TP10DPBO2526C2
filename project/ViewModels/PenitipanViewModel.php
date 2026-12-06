<?php
class PenitipanViewModel{
    public function __construct(private PenitipanModel $model, private KamarModel $kamarModel, private HewanModel $hewanModel) {}

    // Menampilkan daftar seluruh data penitipan
    public function renderList(string $viewPath): string
    {
        $penitipans = $this->model->getAllPenitipan();
        $rowsHtml = '';

        foreach ($penitipans as $item) {
            $id_penitipan = (int) $item['id_penitipan'];
            $nama_pemilik = $this->escape((string) $item['nama_pemilik']);
            $nama_hewan = $this->escape((string) $item['nama_hewan']);
            $kode_kamar = $this->escape((string) $item['kode_kamar']);
            $tanggal_masuk = $this->escape((string) $item['tanggal_masuk']);
            $tanggal_keluar = $this->escape((string) $item['tanggal_keluar']);
            $status_penitipan = $this->escape((string) $item['status_penitipan']);

            $rowsHtml .= "<tr>
                <td>{$nama_pemilik}</td>
                <td>{$nama_hewan}</td>
                <td>{$kode_kamar}</td>
                <td>{$tanggal_masuk}</td>
                <td>{$tanggal_keluar}</td>
                <td>{$status_penitipan}</td>
                <td>
                    <a class=\"action-link action-edit\" href=\"index.php?entity=penitipan&action=edit&id={$id_penitipan}\">Edit</a>
                    <a class=\"action-link action-delete\" href=\"index.php?entity=penitipan&action=delete&id={$id_penitipan}\" onclick=\"return confirm('Yakin ingin menghapus penitipan ini?');\">Hapus</a>
                </td>
            </tr>";
        }

        $pageTitle = 'Daftar Penitipan';

        return $this->renderView($viewPath, $pageTitle, [
            '{{page_title}}' => $this->escape($pageTitle),
            '{{penitipan_rows}}' => $rowsHtml ?: '<tr><td colspan="7">Data kosong</td></tr>',
        ]);
    }

    // Menampilkan form tambah atau edit data penitipan
    public function renderForm(string $viewPath, ?int $id_penitipan = null): string
    {
        $penitipan = $id_penitipan !== null ? $this->model->getByIdPenitipan($id_penitipan) : null;
        $isEdit = $penitipan !== null;

        $formTitle = $isEdit ? 'Edit Penitipan' : 'Tambah Penitipan';
        $formAction = $isEdit
            ? 'index.php?entity=penitipan&action=update&id=' . (int) $penitipan['id_penitipan']
            : 'index.php?entity=penitipan&action=save';

        $tanggal_masuk = $isEdit ? $this->escape((string) $penitipan['tanggal_masuk']) : '';
        $tanggal_keluar = $isEdit ? $this->escape((string) $penitipan['tanggal_keluar']) : '';
        $status_penitipan = $isEdit ? (string) $penitipan['status_penitipan'] : '';
        $id_hewan = $isEdit ? (int) $penitipan['id_hewan'] : 0;
        $id_kamar = $isEdit ? (int) $penitipan['id_kamar'] : 0;

        // Mengambil data hewan dan pemilik
        $hewans = $this->hewanModel->getAllHewan();
        $hewanOptions = '';

        foreach ($hewans as $hewan) {
            $id = (int) $hewan['id_hewan'];
            $nama = $this->escape((string) $hewan['nama_hewan']);
            $pemilik = $this->escape((string) $hewan['nama_pemilik']);
            $selected = $id === $id_hewan ? 'selected' : '';

            $hewanOptions .= "<option value=\"{$id}\" {$selected}>{$pemilik} - {$nama}</option>";
        }

        // Mengambil data kamar
        $kamars = $this->kamarModel->getAllKamar();
        $kamarOptions = '';

        foreach ($kamars as $kamar) {
            $id = (int) $kamar['id_kamar'];
            $kode = $this->escape((string) $kamar['kode_kamar']);
            $selected = $id === $id_kamar ? 'selected' : '';

            $kamarOptions .= "<option value=\"{$id}\" {$selected}>{$kode}</option>";
        }

        // Menyiapkan pilihan status penitipan
        $statuses = ['Dipesan', 'Berlangsung', 'Selesai', 'Dibatalkan'];
        $statusOptions = '';

        foreach ($statuses as $status) {
            $selected = $status === $status_penitipan ? 'selected' : '';
            $statusOptions .= "<option value=\"{$status}\" {$selected}>{$status}</option>";
        }

        return $this->renderView($viewPath, $formTitle, [
            '{{form_title}}' => $this->escape($formTitle),
            '{{form_action}}' => $this->escape($formAction),
            '{{tanggal_masuk}}' => $tanggal_masuk,
            '{{tanggal_keluar}}' => $tanggal_keluar,
            '{{hewan_options}}' => $hewanOptions,
            '{{kamar_options}}' => $kamarOptions,
            '{{status_options}}' => $statusOptions,
        ]);
    }

    // Menambahkan data penitipan
    public function addPenitipan(int $id_hewan, int $id_kamar, string $tanggal_masuk, string $tanggal_keluar, string $status_penitipan): bool
    {
        return $this->model->createPenitipan($id_hewan, $id_kamar, $tanggal_masuk, $tanggal_keluar, $status_penitipan);
    }

    // Mengubah data penitipan
    public function updatePenitipan(int $id_penitipan, int $id_hewan, int $id_kamar, string $tanggal_masuk, string $tanggal_keluar, string $status_penitipan): bool
    {
        return $this->model->updatePenitipan($id_penitipan, $id_hewan, $id_kamar, $tanggal_masuk, $tanggal_keluar, $status_penitipan);
    }

    // Menghapus data penitipan
    public function deletePenitipan(int $id_penitipan): bool
    {
        return $this->model->deletePenitipan($id_penitipan);
    }

    // Membaca template HTML dan mengganti placeholder dengan data
    private function renderView(string $viewPath, string $pageTitle, array $bindings): string
    {
        $content = str_replace(
            array_keys($bindings),
            array_values($bindings),
            (string) file_get_contents($viewPath)
        );

        $layoutPath = dirname($viewPath) . '/layout.html';

        return str_replace(
            ['{{page_title}}', '{{content}}'],
            [$this->escape($pageTitle), $content],
            (string) file_get_contents($layoutPath)
        );
    }

    // Melakukan sanitasi data menggunakan htmlspecialchars
    private function escape(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    }
}