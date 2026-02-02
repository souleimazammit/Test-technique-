import { Routes } from '@angular/router';
import { ImportExcelComponent } from './components/import-excel/import-excel.component';
import { SalleComponent } from './components/salle/salle.component';
import { ConcertComponent } from './components/concert/concert.component';
import { AppComponent } from './app.component';
import { CreateGroupeComponent } from './components/groupe/create-groupe/create-groupe.component';

export const routes: Routes = [
  // Dashboard principal dans AppComponent
  { path: 'dashboard', component: AppComponent },

  // Gestion des salles
  { path: 'salles', component: SalleComponent },


  // Gestion des concerts
  { path: 'concerts', component: ConcertComponent },

  // Import Excel
  { path: 'import', component: ImportExcelComponent },

  { path: 'create-groupe', component: CreateGroupeComponent },
  { path: '', redirectTo: 'dashboard', pathMatch: 'full' },

  // Redirection par défaut vers le dashboard
  { path: '', redirectTo: 'dashboard', pathMatch: 'full' },

  // Route wildcard pour page 404 (optionnel)
  { path: '**', redirectTo: 'dashboard' }
];
