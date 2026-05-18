<?php

namespace App\Helpers;

class DateTranslator
{
    public static function tradutor_mes ($mes) {
        switch($mes) {
            case 'Jan': return 'Jan';
            case 'January': return 'JANEIRO';
            case 'Feb': return 'Fev';
            case 'February': return 'FEVEREIRO';
            case 'Mar': return 'Mar';
            case 'March': return 'MARÇO';
            case 'Apr': return 'Abr';
            case 'April': return 'ABRIL';
            case 'May': return 'Mai';
            case 'May': return 'MAIO';
            case 'Jun': return 'Jun';
            case 'June': return 'JUNHO';
            case 'Jul': return 'Jul';
            case 'July': return 'JULY';
            case 'Aug': return 'Ago';
            case 'August': return 'AGOSTO';
            case 'Sep': return 'Set';
            case 'September': return 'SETEMBRO';
            case 'Oct': return 'Out';
            case 'October': return 'OUTUBRO';
            case 'Nov': return 'Nov';
            case 'November': return 'NOVEMBRO';
            case 'Dec': return 'Dez';
            case 'December': return 'DEZEMBRO';
        }
        
    }

    public static function tradutor_dia ($dia) {
        switch($dia) {
            case 'Sun': return 'Dom';
            case 'Sanday': return 'DOMINGO';
            case 'Mon': return 'Seg';
            case 'Monday': return 'SEGUNDA-FEIRA';
            case 'Tue': return 'Ter';
            case 'Tuesday': return 'TERÇA-FEIRA';
            case 'Wed': return 'Qua';
            case 'Wednesday': return 'QUARTA-FEIRA';
            case 'Thu': return 'Qui';
            case 'Thursday': return 'QUINTA-FEIRA';
            case 'Fri': return 'Sex';
            case 'Friday': return 'SEXTA-FEIRA';
            case 'Sat': return 'Sáb';
            case 'Saturday': return 'SÁBADO';
        }
    }
    
}