@extends('layout.layout')

@section('title', 'About Page')

@section('content')
  <div class="" style="margin-top: 6rem;">
    
  <p style="font-weight: bold; color:#333;">Kami adalah <span style="font-weight:bold; color:#007ACC;">EduFun</span></p>

  
  
    <div class="container">
      <div class="row mb-5">
        <div class="col-6 "><h1 style="color:#333;">Kami hadir sebagai bentuk <span style="font-weight:bold; color:#007ACC;">revolusi</span> dari Pendidikan di Indonesia</h1></div>
        <div class="col-4"></div>
        
        <!-- <div class="col-12  bg-info text-white">Column 1</div>
        <div class="col-12  bg-warning text-white">Column 2</div>
        <div class="col-12  bg-danger text-white">Column 3</div> -->
      </div>
      
      <div class="row mb-5" style="display: flex; gap: 10px;">
        <img src="{{asset('images/learn1.jpg')}}" alt="" style="width: 600px; height: 400px;">
        <img src="{{asset('images/learn2.jpg')}}" alt="" style="width: 600px; height: 400px;">

      </div>

      <div class="row">
        
        <h1 style="text-align: center; " class="col-5">Cerita Kami <svg style="width: 48px; height: 48px;" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-down-right-icon lucide-arrow-down-right"><path d="m7 7 10 10"/><path d="M17 7v10H7"/></svg></h1>

        <div class="col-7">
          <p style="font-weight: 500;">EduFun adalah perusahaan Pendidikan berbasis teknologi sal Indoneisa. EduFun menyediakan layanan akses Pendidikan dalam format tulisan Berbahasa Indonesia yang disajikan secara online melalui website.</p>
          <p style="font-weight: 500;">Hingga Juni 2024, EduFun memiliki lebih dari 10 ribu pengguna. EduFun hadir sebagai bentuk revolusi dari Pendidikan di Indonesia dengan mengedepankan cara berpikir kritis, logis, rasional,dan ubmber pengetahuan sains yang terintegrasi terhadap semua mahasiswa IT di Indonesia. EduFun bercita-cita mencetak generasi Indonesia yang memahami ilmu pengetahuan dan cinta belajar.</p>
        </d>
      </div>
    </div>

  </div>
@endsection