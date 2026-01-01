<?php

class Cetak_daftarhadir extends CI_Controller
{
	public function cetak_dh()
	{
		$this->load->library('dompdf_gen');

		// biasanya dari model
		// $data['peserta'] = $this->db->get('tb_peserta')->result_array();
		$data['title'] = "Cetak";

		// render HTML
		$html = $this->load->view('cetak_daftarhadir', $data, true);

		$this->dompdf_gen->dompdf->loadHtml($html);
		$this->dompdf_gen->dompdf->setPaper('A4', 'portrait');
		$this->dompdf_gen->dompdf->render();

		// tampil di browser
		$this->dompdf_gen->dompdf->stream(
			"daftar_hadir.pdf",
			["Attachment" => false]
		);
	}

}
