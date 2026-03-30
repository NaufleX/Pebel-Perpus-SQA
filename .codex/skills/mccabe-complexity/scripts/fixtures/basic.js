function evaluasiKelulusan(nilai, kehadiran) {
  if (nilai >= 75) {
    if (kehadiran >= 80) {
      return "Lulus";
    }

    return "Remedial";
  }

  return "Tidak Lulus";
}
