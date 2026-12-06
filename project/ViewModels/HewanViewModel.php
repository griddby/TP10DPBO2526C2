<?php
class HewanViewModel{
    public function __construct(private HewanModel $model, private PemilikModel $pemilikModel) {}

    // Menampilkan daftar seluruh data hewan
    public function renderList(string $viewPath): string
    {
        $hewans = $this->model->getAllHewan();
        $rowsHtml = '';

        foreach ($hewans as $item) {
            $id_hewan = (int) $item['id_hewan'];
            $nama_pemilik = $this->escape((string) $item['nama_pemilik']);
            $nama_hewan = $this->escape((string) $item['nama_hewan']);
            $jenis_hewan = $this->escape((string) $item['jenis_hewan']);

            $rowsHtml .= "<tr>
                <td>{$nama_pemilik}</td>
                <td>{$nama_hewan}</td>
                <td>{$jenis_hewan}</td>
                <td>
                    <a class=\"action-link action-edit\" href=\"index.php?entity=hewan&action=edit&id={$id_hewan}\">Edit</a>
                    <a class=\"action-link action-delete\" href=\"index.php?entity=hewan&action=delete&id={$id_hewan}\" onclick=\"return confirm('Yakin ingin menghapus hewan ini?');\">Hapus</a>
                </td>
            </tr>";
        }

        $pageTitle = 'Daftar Hewan';

        return $this->renderView($viewPath, $pageTitle, [
            '{{page_title}}' => $this->escape($pageTitle),
            '{{hewan_rows}}' => $rowsHtml ?: '<tr><td colspan="4">Data kosong</td></tr>',
        ]);
    }

    // Menampilkan form tambah atau edit data hewan
    public function renderForm(string $viewPath, ?int $id_hewan = null): string
    {
        $hewan = $id_hewan !== null ? $this->model->getByIdHewan($id_hewan) : null;
        $isEdit = $hewan !== null;

        $formTitle = $isEdit ? 'Edit Hewan' : 'Tambah Hewan';
        $formAction = $isEdit
            ? 'index.php?entity=hewan&action=update&id=' . (int) $hewan['id_hewan']
            : 'index.php?entity=hewan&action=save';

        $nama_hewan = $isEdit ? $this->escape((string) $hewan['nama_hewan']) : '';
        $jenis_hewan = $isEdit ? (string) $hewan['jenis_hewan'] : '';
        $id_pemilik = $isEdit ? (int) $hewan['id_pemilik'] : 0;

        $pemiliks = $this->pemilikModel->getAllPemilik();
        $pemilikOptions = '';

        foreach ($pemiliks as $pemilik) {
            $id = (int) $pemilik['id_pemilik'];
            $nama = $this->escape((string) $pemilik['nama_pemilik']);
            $selected = $id === $id_pemilik ? 'selected' : '';

            $pemilikOptions .= "<option value=\"{$id}\" {$selected}>{$nama}</option>";
        }

        return $this->renderView($viewPath, $formTitle, [
            '{{form_title}}' => $this->escape($formTitle),
            '{{form_action}}' => $this->escape($formAction),
            '{{nama_hewan}}' => $nama_hewan,
            '{{pemilik_options}}' => $pemilikOptions,
            '{{jenis_kucing}}' => $jenis_hewan === 'Kucing' ? 'selected' : '',
            '{{jenis_anjing}}' => $jenis_hewan === 'Anjing' ? 'selected' : '',
            '{{jenis_kelinci}}' => $jenis_hewan === 'Kelinci' ? 'selected' : '',
            '{{jenis_hamster}}' => $jenis_hewan === 'Hamster' ? 'selected' : '',
        ]);
    }

    // Menambahkan data hewan
    public function addHewan(int $id_pemilik, string $nama_hewan, string $jenis_hewan): bool
    {
        return $this->model->createHewan($id_pemilik, $nama_hewan, $jenis_hewan);
    }

    // Mengubah data hewan
    public function updateHewan(int $id_hewan, int $id_pemilik, string $nama_hewan, string $jenis_hewan): bool
    {
        return $this->model->updateHewan($id_hewan, $id_pemilik, $nama_hewan, $jenis_hewan);
    }

    // Menghapus data hewan
    public function deleteHewan(int $id_hewan): bool
    {
        return $this->model->deleteHewan($id_hewan);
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