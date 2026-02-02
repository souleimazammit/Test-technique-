import { Component, OnInit } from '@angular/core';
import { FormsModule } from '@angular/forms';
import { HttpClientModule, HttpClient } from '@angular/common/http';
import { NgForOf, NgIf, JsonPipe } from '@angular/common';

@Component({
  selector: 'app-concert',
  standalone: true,
  imports: [FormsModule, HttpClientModule, NgForOf, NgIf, JsonPipe],
  templateUrl: './concert.component.html',
  styleUrls: ['./concert.component.css']
})
export class ConcertComponent implements OnInit {
  salles: any[] = [];
  groupes: any[] = [];
  concert: any = { dateConcert: null, salleId: null, groupeId: null };
  loadingSalles = true;
  loadingGroupes = true;

  constructor(private http: HttpClient) {}

  ngOnInit(): void {
    this.loadSalles();
    this.loadGroupes();
  }

  loadSalles() {
    this.http.get<any[]>('http://localhost:8000/api/salles')
      .subscribe({
        next: data => {
          this.salles = data;
          this.loadingSalles = false;
        },
        error: err => {
          console.error('Erreur chargement salles', err);
          this.loadingSalles = false;
        }
      });
  }

  loadGroupes() {
    this.http.get<any[]>('http://localhost:8000/api/groupes')
      .subscribe({
        next: data => {
          this.groupes = data;
          this.loadingGroupes = false;
        },
        error: err => {
          console.error('Erreur chargement groupes', err);
          this.loadingGroupes = false;
        }
      });
  }

  saveConcert() {
    if (!this.concert.dateConcert || !this.concert.salleId || !this.concert.groupeId) {
      alert('Veuillez remplir tous les champs !');
      return;
    }

    console.log('Données envoyées au backend:', this.concert);

    this.http.post('http://localhost:8000/api/concerts', this.concert)
      .subscribe({
        next: () => {
          alert('Concert enregistré !');
          this.concert = { dateConcert: null, salleId: null, groupeId: null };
        },
        error: err => alert('Erreur : ' + (err.error?.error || err.message))
      });
  }
}
