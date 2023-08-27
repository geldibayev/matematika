@extends('adminlte::page')
@section('css')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/katex@0.16.8/dist/katex.min.css" integrity="sha384-GvrOXuhMATgEsSwCs4smul74iXGOixntILdUW9XmUC6+HX0sLNAK3q71HotJqlAn" crossorigin="anonymous">
@stop
@section('title', 'Dashboard')

@section('content_header')
    <h1>Matematika so'zlik</h1>
@stop

@section('content')
    <div class="row">
        <div class="col-md-4">
            <x-adminlte-small-box title="424" text="Terminler" icon="fas fa-math text-white"
                                  theme="info" url="#" url-text="View details"/>
        </div>
    </div>
    <p id="formula">
        $\textbf{Абсолютная величина (модуль) действительного числа $a$} -
        \textbf{haq{\i}yq{\i}y $a$ san{\i}n{\i}\'{n} absolyut shamas{\i} (moduli)} -
        \text{haq{\i}yq{\i}y $a$ san{\i} menen t\'{o}mendegishe an{\i}qlan\'{g}an,
        $|a|$ belgisi menen belgilenetu\'{g}{\i}n teris emes san:}$
        $$
        |a|=\left\{
        \begin{array}{ll}
        a, & \text{eger} \ a\ge 0 \ \text{bolsa}, \\ [1mm]
        -a, & \text{eger} \ a< 0 \ \text{bolsa}.
        \end{array}
        \right.
        $$

        $
        \text{M{\i}sal{\i}:}$ $|3|=3$, $|0|=0$, $|-3,1|=3,1.
        \newline \text{Absolyut shaman{\i}\'{n} q\'{a}siyetleri:}
        $ $\text{1)}$ $|a|=|-a|$; $\text{2)}$ $|a+b|\le |a|+|b|$; 3) $|a-b|\ge |a|-|b|$; 4) $|ab|=|a|\cdot|b|$; 5) $|\displaystyle\frac{a}{b}|=\frac{|a|}{|b|}$, $(b\neq 0)$; 6) $|a|^2=|a^2|=a^2$.


        $\\ \textbf{Аксиомы планиметрии} - \textbf{Planimetriya aksiomalar{\i}} - \text{1) Noqat h\'{a}m tuwr{\i} s{\i}z{\i}qlar tiyisliligini\'{n} tiykar\'{g}{\i} q\'{a}siyetleri:}$
$
        \text{$I_1$. H\'{a}r qanday tuwr{\i} s{\i}z{\i}qt{\i} almay{\i}q, sol tuwr{\i} s{\i}z{\i}qqa tiyisli bol\'{g}an noqatlar h\'{a}m, tiyisli bolma\'{g}an noqatlar h\'{a}m bar bolad{\i}.}
$
$        \text{$I_2$. H\'{a}r qanday eki noqattan tuwr{\i} s{\i}z{\i}q \'{o}tkiziw m\'{u}mkin h\'{a}m tek birew.}
$
$        \text{2) Noqatt{\i}\'{n} tuwr{\i}da h\'{a}m tegislikte jaylas{\i}w{\i}n{\i}\'{n} tiykar\'{g}{\i} q\'{a}siyetleri:}
$
$        \text{${II}_1$. Tuwr{\i} s{\i}z{\i}qta\'{g}{\i} \'{u}sh noqattan birewi h\'{a}m tek birewi qal\'{g}an noqatlard{\i}\'{n} aras{\i}nda jatad{\i}.}
$
    </p>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            renderMathInElement(document.body, {
                delimiters: [
                    {left: '$$', right: '$$', display: true},
                    {left: '$', right: '$', display: false},
                    {left: '\\(', right: '\\)', display: false},
                    {left: '\\[', right: '\\]', display: true}
                ],
                throwOnError : false
            });
        });
    </script>
@stop
@section('js')
    <script defer src="https://cdn.jsdelivr.net/npm/katex@0.16.8/dist/katex.min.js" integrity="sha384-cpW21h6RZv/phavutF+AuVYrr+dA8xD9zs6FwLpaCct6O9ctzYFfFr4dgmgccOTx" crossorigin="anonymous"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/katex@0.16.8/dist/contrib/auto-render.min.js" integrity="sha384-+VBxd3r6XgURycqtZ117nYw44OOcIax56Z4dCRWbxyPt0Koah1uHoK0o4+/RRE05" crossorigin="anonymous"></script>
@stop
