import { ComponentFixture, TestBed } from '@angular/core/testing';

import { ImportExcelcomponent } from './import-excel';

describe('ImportExcel', () => {
  let component: ImportExcelcomponent;
  let fixture: ComponentFixture<ImportExcelcomponent>;

  beforeEach(async () => {
    await TestBed.configureTestingModule({
      imports: [ImportExcelcomponent]
    })
    .compileComponents();

    fixture = TestBed.createComponent(ImportExcelcomponent);
    component = fixture.componentInstance;
    await fixture.whenStable();
  });

  it('should create', () => {
    expect(component).toBeTruthy();
  });
});
