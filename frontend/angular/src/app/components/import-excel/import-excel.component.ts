import { Component } from '@angular/core';
import { ApiService } from '../../services/api.service';

@Component({
  selector: 'app-import-excel',
  standalone: true,
  templateUrl: './import-excel.component.html',
  styleUrls: ['./import-excel.component.css']
})
export class ImportExcelComponent {

  selectedFile: File | null = null;
  message = '';
  isSuccess = false;
  loading = false;

  constructor(private api: ApiService) {}

  onFileChange(event: Event) {
    const input = event.target as HTMLInputElement;
    if (input.files && input.files.length > 0) {
      this.selectedFile = input.files[0];
      this.message = '';
    }
  }

  upload(fileInput: HTMLInputElement) {
    if (!this.selectedFile) {
      this.message = 'Veuillez sélectionner un fichier Excel';
      this.isSuccess = false;
      return;
    }

    this.loading = true;

    this.api.importExcel(this.selectedFile).subscribe({
      next: () => {
        this.message = 'Import réussi ✅';
        this.isSuccess = true;
        this.loading = false;
        this.selectedFile = null;
        fileInput.value = '';
      },
      error: () => {
        this.message = 'Erreur lors de l’import ❌';
        this.isSuccess = false;
        this.loading = false;
      }
    });
  }
}
