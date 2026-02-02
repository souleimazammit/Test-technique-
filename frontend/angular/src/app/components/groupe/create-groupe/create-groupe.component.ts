import { Component } from '@angular/core';
import { CommonModule } from '@angular/common';
import { FormBuilder, FormGroup, Validators, ReactiveFormsModule } from '@angular/forms';
import { ApiService } from '../../../services/api.service';

@Component({
  selector: 'app-create-groupe',
  standalone: true,
  imports: [CommonModule, ReactiveFormsModule],
  templateUrl: './create-groupe.component.html',
  styleUrls: ['./create-groupe.component.css']
})
export class CreateGroupeComponent {

  groupeForm: FormGroup;
  loading = false;
  message = '';
  isSuccess = false;

  constructor(
    private fb: FormBuilder,
    private api: ApiService
  ) {
    this.groupeForm = this.fb.group({
      nom: ['', Validators.required],
      origine: [''],
      ville: [''],
      anneeDebut: [null, Validators.required],
      anneeSeparation: [null],
      fondateurs: [''],
      nombreMembres: [null, [Validators.required, Validators.min(1)]],
      courantMusical: ['']
    });
  }

  submit() {
    if (this.groupeForm.invalid) {
      this.groupeForm.markAllAsTouched();
      return;
    }

    this.loading = true;

    this.api.createGroupe(this.groupeForm.value).subscribe({
      next: () => {
        this.message = 'Groupe créé avec succès ✅';
        this.isSuccess = true;
        this.loading = false;
        this.groupeForm.reset();
      },
      error: () => {
        this.message = 'Erreur lors de la création ❌';
        this.isSuccess = false;
        this.loading = false;
      }
    });
  }
}
