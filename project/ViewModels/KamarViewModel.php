<?php
class KamarViewModel{
    public function __construct(private KamarModel $model) {}

    // Menampilkan daftar seluruh data kamar
    public function renderList(string $viewPath): string
    {
        $kamars = $this->model->getAllKamar();
        $rowsHtml = '';

        foreach ($kamars as $item) {
            $id_kamar = (int) $item['id_kamar'];
            $kode_kamar = $this->escape((string) $item['kode_kamar']);
            $jenis_hewan = $this->escape((string) $item['jenis_hewan']);
            $harga_per_hari = $this->escape(number_format((float) $item['harga_per_hari'], 0, ',', '.'));
            $status_kamar = $this->escape((string) $item['status_kamar']);

            $rowsHtml .= "<tr>
                <td>{$kode_kamar}</td>
                <td>{$jenis_hewan}</td>
                <td>Rp {$harga_per_hari}</td>
                <td>{$status_kamar}</td>
                <td>
                    <a class=\"action-link action-edit\" href=\"index.php?entity=kamar&action=edit&id={$id_kamar}\">Edit</a>
                    <a class=\"action-link action-delete\" href=\"index.php?entity=kamar&action=delete&id={$id_kamar}\" onclick=\"return confirm('Yakin ingin menghapus kamar ini?');\">Hapus</a>
                </td>
            </tr>";
        }

        $pageTitle = 'Daftar Kamar';

        return $this->renderView($viewPath, $pageTitle, [
            '{{page_title}}' => $this->escape($pageTitle),
            '{{kamar_rows}}' => $rowsHtml ?: '<tr><td colspan="5">Data kosong</td></tr>',
        ]);
    }

    // Menampilkan form tambah atau edit data kamar
    public function renderForm(string $viewPath, ?int $id_kamar = null): string
    {
        $kamar = $id_kamar !== null ? $this->model->getByIdKamar($id_kamar) : null;
        $isEdit = $kamar !== null;

        $formTitle = $isEdit ? 'Edit Kamar' : 'Tambah Kamar';
        $formAction = $isEdit
            ? 'index.php?entity=kamar&action=update&id=' . (int) $kamar['id_kamar']
            : 'index.php?entity=kamar&action=save';

        $kode_kamar = $isEdit ? $this->escape((string) $kamar['kode_kamar']) : '';
        $jenis_hewan = $isEdit ? (string) $kamar['jenis_hewan'] : '';
        $harga_per_hari = $isEdit ? (string) $kamar['harga_per_hari'] : '';
        $status_kamar = $isEdit ? (string) $kamar['status_kamar'] : '';

        return $this->renderView($viewPath, $formTitle, [
            '{{form_title}}' => $this->escape($formTitle),
            '{{form_action}}' => $this->escape($formAction),
            '{{kode_kamar}}' => $kode_kamar,
            '{{harga_per_hari}}' => $this->escape($harga_per_hari),
            '{{jenis_kucing}}' => $jenis_hewan === 'Kucing' ? 'selected' : '',
            '{{jenis_anjing}}' => $jenis_hewan === 'Anjing' ? 'selected' : '',
            '{{jenis_kelinci}}' => $jenis_hewan === 'Kelinci' ? 'selected' : '',
            '{{jenis_hamster}}' => $jenis_hewan === 'Hamster' ? 'selected' : '',
            '{{status_tersedia}}' => $status_kamar === 'Tersedia' ? 'selected' : '',
            '{{status_terisi}}' => $status_kamar === 'Terisi' ? 'selected' : '',
        ]);
    }

    // Menambahkan data kamar
    public function addKamar(string $kode_kamar, string $jenis_hewan, float $harga_per_hari, string $status_kamar): bool
    {
        return $this->model->createKamar($kode_kamar, $jenis_hewan, $harga_per_hari, $status_kamar);
    }

    // Mengubah data kamar
    public function updateKamar(int $id_kamar, string $kode_kamar, string $jenis_hewan, float $harga_per_hari, string $status_kamar): bool
    {
        return $this->model->updateKamar($id_kamar, $kode_kamar, $jenis_hewan, $harga_per_hari, $status_kamar);
    }

    // Menghapus data kamar
    public function deleteKamar(int $id_kamar): bool
    {
        return $this->model->deleteKamar($id_kamar);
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