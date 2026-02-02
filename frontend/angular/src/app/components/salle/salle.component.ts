import { Component, OnInit } from '@angular/core';
import { CommonModule } from '@angular/common';
import { FormsModule } from '@angular/forms';
import { HttpClient } from '@angular/common/http';

@Component({
  selector: 'app-salle',
  standalone: true,
  imports: [CommonModule, FormsModule],
  templateUrl: './salle.component.html',
  styleUrls: ['./salle.component.css']
})
export class SalleComponent implements OnInit {

  salles: any[] = [];
  salle = {
    nom: '',
    ville: '',
    capacite: 0
  };

  private apiUrl = 'http://localhost:8000/api/salles';

  constructor(private http: HttpClient) {}

  ngOnInit(): void {
    this.loadSalles();
  }

  loadSalles() {
    this.http.get<any[]>(this.apiUrl).subscribe(data => {
      this.salles = data;
    });
  }

  addSalle() {
    this.http.post(this.apiUrl, this.salle).subscribe(() => {
      this.loadSalles();
      this.salle = { nom: '', ville: '', capacite: 0 };
    });
  }

  deleteSalle(id: number) {
    this.http.delete(`${this.apiUrl}/${id}`).subscribe(() => {
      this.loadSalles();
    });
  }
}
