@extends('layouts.maintars')

@section('title', 'Tentang Kami - Teman Arsitek')

@section('content')

<div class="container">

  <div class="about-section">
    <h2>Tentang Kami</h2>
    <p><strong>Teman Arsitek</strong> adalah platform digital yang mempertemukan masyarakat dengan arsitek dan desainer interior profesional. 
    Kami hadir untuk mempermudah Anda dalam mencari inspirasi, melihat portofolio, hingga melakukan konsultasi langsung dengan arsitek terpercaya.</p>
  </div>

  <div class="about-section">
    <h2>Visi & Misi</h2>
    <p><strong>Visi:</strong> Menjadi platform terpercaya dalam menyediakan layanan arsitektur & desain interior untuk semua kalangan.</p>
    <p><strong>Misi:</strong></p>
    <ul>
      <li>Menghubungkan masyarakat dengan arsitek berkualitas.</li>
      <li>Menyediakan inspirasi desain rumah melalui galeri portofolio.</li>
      <li>Memberikan layanan konsultasi yang cepat dan transparan.</li>
      <li>Memajukan industri arsitektur melalui teknologi digital.</li>
    </ul>
  </div>

  <div class="about-section">
    <h2>Tim Kami</h2>
    <div class="team">
      <div class="team-card">
        <img src="{{ asset('img/team1.jpg') }}" alt="CEO">
        <h4>Sandro Delino</h4>
        <p>UI/UX Designer</p>
      </div>
      <div class="team-card">
        <img src="{{ asset('img/team2.jpg') }}" alt="CTO">
        <h4>M Azra P</h4>
        <p>Front End</p>
      </div>
      <div class="team-card">
        <img src="{{ asset('img/team3.jpg') }}" alt="UI Designer">
        <h4>Samuel Sbastian N</h4>
        <p>Backend</p>
      </div>
    </div>
  </div>
</div>
@endsection

<link href="{{ asset('css/styless.css') }}" rel="stylesheet"/>