<?php
class PemilikViewModel{
    public function __construct(private PemilikModel $model) {}

    // Menampilkan daftar seluruh data pemilik
    public function renderList(string $viewPath): string
    {
        $pemiliks = $this->model->getAllPemilik();
        $rowsHtml = '';

        foreach ($pemiliks as $item) {
            $id_pemilik = (int) $item['id_pemilik'];
            $nama_pemilik = $this->escape((string) $item['nama_pemilik']);
            $no_hp = $this->escape((string) $item['no_hp']);

            $rowsHtml .= "<tr>
                <td>{$nama_pemilik}</td>
                <td>{$no_hp}</td>
                <td>
                    <a class=\"action-link action-edit\" href=\"index.php?entity=pemilik&action=edit&id={$id_pemilik}\">Edit</a>
                    <a class=\"action-link action-delete\" href=\"index.php?entity=pemilik&action=delete&id={$id_pemilik}\" onclick=\"return confirm('Yakin ingin menghapus pemilik ini?');\">Hapus</a>
                </td>
            </tr>";
        }

        $pageTitle = 'Daftar Pemilik';

        return $this->renderView($viewPath, $pageTitle, [
            '{{page_title}}' => $this->escape($pageTitle),
            '{{pemilik_rows}}' => $rowsHtml ?: '<tr><td colspan="3">Data kosong</td></tr>',
        ]);
    }

    // Menampilkan form tambah atau edit data pemilik
    public function renderForm(string $viewPath, ?int $id_pemilik = null): string
    {
        $pemilik = $id_pemilik !== null ? $this->model->getByIdPemilik($id_pemilik) : null;
        $isEdit = $pemilik !== null;

        $formTitle = $isEdit ? 'Edit Pemilik' : 'Tambah Pemilik';
        $formAction = $isEdit
            ? 'index.php?entity=pemilik&action=update&id=' . (int) $pemilik['id_pemilik']
            : 'index.php?entity=pemilik&action=save';

        $nama_pemilik = $isEdit ? $this->escape((string) $pemilik['nama_pemilik']) : '';
        $no_hp = $isEdit ? $this->escape((string) $pemilik['no_hp']) : '';

        return $this->renderView($viewPath, $formTitle, [
            '{{form_title}}' => $this->escape($formTitle),
            '{{form_action}}' => $this->escape($formAction),
            '{{nama_pemilik}}' => $nama_pemilik,
            '{{no_hp}}' => $no_hp,
        ]);
    }

    // Menambahkan data pemilik
    public function addPemilik(string $nama_pemilik, string $no_hp): bool
    {
        return $this->model->createPemilik($nama_pemilik, $no_hp);
    }

    // Mengubah data pemilik
    public function updatePemilik(int $id_pemilik, string $nama_pemilik, string $no_hp): bool
    {
        return $this->model->updatePemilik($id_pemilik, $nama_pemilik, $no_hp);
    }

    // Menghapus data pemilik
    public function deletePemilik(int $id_pemilik): bool
    {
        return $this->model->deletePemilik($id_pemilik);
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