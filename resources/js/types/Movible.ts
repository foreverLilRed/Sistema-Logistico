export interface Movible {
    tipo: string
}
export interface MovibleForm {
    movible_type: string;
}

export function defaultMovibleForm(){
    return{
        movible_type: ""
    }
}
