import { Injectable } from '@angular/core';
import { HttpClient } from '@angular/common/http';
import { Observable } from 'rxjs';

@Injectable({
  providedIn: 'root'
})
export class ApiService {

  private API_URL = 'http://localhost:8000/api';

  constructor(private http: HttpClient) {}

  // ================= IMPORT EXCEL =================
  importExcel(file: File): Observable<any> {
    const formData = new FormData();
    formData.append('file', file);

    return this.http.post(`${this.API_URL}/import/excel`, formData);
  }

  // ================= SALLES =================
  getSalles(): Observable<any[]> {
    return this.http.get<any[]>(`${this.API_URL}/salles`);
  }

  createSalle(salle: any): Observable<any> {
    return this.http.post(`${this.API_URL}/salles`, salle);
  }

  deleteSalle(id: number): Observable<any> {
    return this.http.delete(`${this.API_URL}/salles/${id}`);
  }

  // ================= CONCERT =================
  createConcert(concert: any): Observable<any> {
    return this.http.post(`${this.API_URL}/concerts`, concert);
  }
  // ================= GROUPES =================
getGroupes() {
  return this.http.get<any[]>(`${this.API_URL}/groupes`);
}

createGroupe(groupe: any) {
  return this.http.post(`${this.API_URL}/groupes`, groupe);
}

}
