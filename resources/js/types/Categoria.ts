export interface Categoria {
    id: number;
    nombre: string;
    descripcion?: string; // Opcional
    creacion: string;
    actualizacion: string;
}

export type CategoriaID = number | null;

export type CategoriaParcial = Partial<Categoria>;

export interface CategoriaForm {
    nombre: string;
    descripcion?: string;
    [key: string]: any;
}

export function defaultCategoriaForm(): CategoriaForm {
    return {
      nombre: "",
      descripcion: "",
    };
  }