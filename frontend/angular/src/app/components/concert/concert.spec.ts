import { ComponentFixture, TestBed } from '@angular/core/testing';
import { ConcertComponent } from './concert.component'; // <-- le nom correct
import { FormsModule } from '@angular/forms'; // si tu utilises [(ngModel)]

describe('ConcertComponent', () => {
  let component: ConcertComponent;
  let fixture: ComponentFixture<ConcertComponent>;

  beforeEach(async () => {
    await TestBed.configureTestingModule({
      declarations: [ConcertComponent],
      imports: [FormsModule] // obligatoire pour ngModel
    }).compileComponents();

    fixture = TestBed.createComponent(ConcertComponent);
    component = fixture.componentInstance;
    fixture.detectChanges();
  });

  it('should create', () => {
    expect(component).toBeTruthy();
  });
});
