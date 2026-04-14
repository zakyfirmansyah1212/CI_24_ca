<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Anggota extends CI_Controller {

    public function __construct(){
        parent::__construct();
        $this->load->model('Anggota_model');
        $this->load->library('form_validation');
    }

    // tampil data
    public function index(){
        $data['anggota'] = $this->Anggota_model->get_all(); // samakan dengan model
        $this->load->view('anggota/index', $data);
    }

    // halaman tambah
    public function tambah(){
        $this->load->view('anggota/tambah');
    }

    // simpan data
    public function simpan(){
        $this->form_validation->set_rules('no_anggota', 'No Anggota', 'required');
        $this->form_validation->set_rules('nama', 'Nama', 'required');
        $this->form_validation->set_rules('alamat', 'Alamat', 'required');
        $this->form_validation->set_rules('telepon', 'Telepon', 'required');
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
        $this->form_validation->set_rules('tgl_daftar', 'Tanggal Daftar', 'required');
        $this->form_validation->set_rules('status', 'Status', 'required');

        if ($this->form_validation->run() == FALSE){
            $this->load->view('anggota/tambah');
        } else {
            $data = [
                'no_anggota' => $this->input->post('no_anggota'),
                'nama' => $this->input->post('nama'),
                'alamat' => $this->input->post('alamat'),
                'telepon' => $this->input->post('telepon'),
                'email' => $this->input->post('email'),
                'tgl_daftar' => $this->input->post('tgl_daftar'),
                'status' => $this->input->post('status')
            ];

            $this->Anggota_model->insert($data);
            redirect('anggota');
        }
    }

    // halaman edit
    public function edit($id){
        $data['anggota'] = $this->Anggota_model->get_by_id($id);
        $this->load->view('anggota/edit', $data);
    }

    // update data
    public function update($id){
        $this->form_validation->set_rules('no_anggota', 'No Anggota', 'required');
        $this->form_validation->set_rules('nama', 'Nama', 'required');
        $this->form_validation->set_rules('alamat', 'Alamat', 'required');
        $this->form_validation->set_rules('telepon', 'Telepon', 'required');
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
        $this->form_validation->set_rules('tgl_daftar', 'Tanggal Daftar', 'required');
        $this->form_validation->set_rules('status', 'Status', 'required');

        if ($this->form_validation->run() == FALSE){
            $data['anggota'] = $this->Anggota_model->get_by_id($id);
            $this->load->view('anggota/edit', $data);
        } else {
            $data = [
                'no_anggota' => $this->input->post('no_anggota'),
                'nama' => $this->input->post('nama'),
                'alamat' => $this->input->post('alamat'),
                'telepon' => $this->input->post('telepon'),
                'email' => $this->input->post('email'),
                'tgl_daftar' => $this->input->post('tgl_daftar'),
                'status' => $this->input->post('status')
            ];

            $this->Anggota_model->update($id, $data);
            redirect('anggota');
        }
    }

    // hapus
    public function hapus($id){
        $this->Anggota_model->delete($id);
        redirect('anggota');
    }
}