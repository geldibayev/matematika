@extends('layouts.user')

@section('style')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/KaTeX/0.16.9/katex.min.css"
          integrity="sha512-fHwaWebuwA7NSF5Qg/af4UeDx9XqUpYpOGgubo3yWu+b2IQR4UeQwbb42Ti7gVAjNtVoI/I9TEoYeu9omwcC6g=="
          crossOrigin="anonymous"/>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/KaTeX/0.16.9/katex.min.js"
            integrity="sha512-LQNxIMR5rXv7o+b1l8+N1EZMfhG7iFZ9HhnbJkTp4zjNr5Wvst75AqUeFDxeRUa7l5vEDyUiAip//r+EFLLCyA=="
            crossOrigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/KaTeX/0.16.9/contrib/auto-render.min.js"
            integrity="sha512-iWiuBS5nt6r60fCz26Nd0Zqe0nbk1ZTIQbl3Kv7kYsX+yKMUFHzjaH2+AnM6vp2Xs+gNmaBAVWJjSmuPw76Efg=="
            crossOrigin="anonymous"></script>
@endsection

@section('content')

    <div class="video pb-2 pt-5">
        <div class="container">
            <div class="section-heading text-center">
                <h2 class="text-dark" style="text-transform: uppercase">
                    MATEMATIKALÍQ BELGILEWLER
                </h2>
            </div>
        </div>
    </div>

    <div class="container pt-4" id="formula">
        Mektep matematika kursında paydalanılatuǵın tiykarǵı simvollar dizimi keltiriledi. Cifrlar hám latın álipbesiniń
        háripleri berilgennen keyin basqa simvollar kórsetiledi, bunda sol jaqtaǵı bolǵanda simvoldıń jazılıwı, al oń
        jaqtaǵı bolǵanda onıń ataması yamasa wazıypası qısqasha keltiriledi.
        $$Cifrlar:$$
        $$0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 0.$$

        <p>&nbsp;</p>

        $$ {Latın\ alfavitiniń\ háripleri:} $$
        $$\begin{array}{cccccccccc} Aa & Bb & Cc & Dd & Ee & Ff & Gg & Hh & Jj & Kk \\ Ll & Mm & Nn & Oo & Pp & Qq & Rr
        & Ss & Tt & Uu \\ Vv & Ww & Xx & Yy & Zz\end{array} $$

        <p>&nbsp;</p>

        $$\begin{array}{ccc}+ & - & qosıw. \\ - & - & alıw. \\ \cdot & - & k\'{o}beytiw (noqat). \\ \times & - &
        kóbeytiw (qıysıq krest, atanaq). \\ : & - & bóliw (qos noqat).\\ / & - & bóliw (qıya sızıq). \\ --& - & bólshek
        sızıǵı. \\ = & - & teń. \\ \neq& - & teń emes. \\ > & - & úlken. \\ \leq & -& úlken emes (kishi yamasa teń). \\
        < & - & kishi. \\ \geq & - & kishi emes (úlken yamasa teń). \\\end{array}$$

        <p>&nbsp;</p>

        $$\begin{array}{ccc}( & - & ashılıwshı\ dóńgelek\ qawsırma. \\ ) & - & jabıwshı\ dóńgelek\ qawsırma. \\ [ & - &
        ashılıwshı\ kvadrat\ qawsırma. \\ ] & - & jabıwshı\ kvadrat\ qawsırma. \\\} & - & ashılıwshı\ figuralıq\
        qawsırma. \\\{ & - & jabıwshı\ figuralıq\ qawsırma. \\\parallel & - & parallellik\ belgisi. \\\nparallel & - &
        parallel\ emeslik\ belgisi. \\\perp & - & perpendikulyarlıq\ belgisi. \\\angle & - & múyesh\ belgisi. \\\smile&
        - & doǵa\ belgisi. \\\wedge & - & múyesh\ shamasınıń\ belgisi. \\\Delta & - & úshmúyeshlik\ belgisi. \\\backsim
        & - & uqsaslıq\ belgisi (\thicksim\ belgiside\ paydalanıladı). \\\^{\circ} & - & gradus\ belgisi\ (qatardıń\
        joqarısına\ jaylasadı). \\\vec{} & - & qatar\ ústindegi\ strelka\ (vektordı\ belgilew\ ushın\ paydalanıladı).
        \\\dot{-} & - & ayqasıwshı\ tuwrılar\ belgisi. \\\uparrow\uparrow & - & (nurlar\ yamasa\ vektorlardıń) \\&&
        birdey\ baǵıtlanǵanlıq\ belgisi. \\\uparrow\downarrow & - & (nurlar\ yamasa\ vektorlardıń)\ qarama-qarsı\
        baǵıtlanǵanlıq\ belgisi. \\\in & - & tiyislilik\ belgisi. \\\not\in & -& tiyisli\ emes\ belgisi. \\\subset & - &
        kirgiziw\ belgisi. \\\not\subset & -& kirmeydi\ belgisi. \\\cup & - & birikpe\ belgisi. \\\cap & - & kesispe\
        belgisi. \\\circ& - & funkciyalardıń\ yamasa\ túrlendiriwlerdiń \\& & kompoziciyası\ belgisi\ (qatarda\
        ornalasadı). \\\Rightarrow & - & kelip\ shıǵıw\ belgisi. \\\end{array}$$
        <p>&nbsp;</p>
        $$\begin{array}{ccc}\Leftrightarrow & -& teń\ kúshlilik\ (ekvivalentlik)\ belgisi. \\\approx & - & juwıq\
        teńlik\ belgisi. \\| & - & vertical\ sızıq. \\\% & - & procent. \\\infty & - & sheksizlik. \\\emptyset &- & bos\
        kóplik. \\\int & - & integral\ belgisi. \\' & -& strix. \\\rightarrow & -& gorizontal\ strelka (umtıladı,\
        sáykes\ keledi). \\\sqrt{\ \ } & - & kvadrat\ koren\ belgisi. \\! & -& faktorial. \\, & -& útir. \\; &- &
        útirli\ noqat. \\\Box & -& kvadratsha. \\* & -& juldızsha. \end{array}$$


        $$Eskertiwler$$

        1) Joqarı klasslarda latın háriplerinen basqa grek alfavitiniń ayırım háripleri de paydalanıladı (alfavittiń
        bári emes):
        $\alpha, \beta, \gamma, \delta, \pi, \rho, \varepsilon, \omega, \Delta, \ldots$
        <p>&nbsp;</p>
        2) Qosımsha maqsetler ushın geyde qaraqalpaq alfavitiniń háripleri de belgilewlerde paydalanıladı. Mısalı,
        $S_{\text{cil}}$ - cilindr betiniń maydanı.


        {{--\newpage
        \chapter[Tiykar\'{g}{\i} belgilewler]{Tiykar\'{g}{\i} belgilewler}\label{1.4}

        Matematikan{\i}\'{n} mektep kurs{\i}nda qab{\i}l etilgen tiykar\'{g}{\i} belgilewlerdi keltiremiz.
        Ba\'{g}anan{\i}\'{n} sol ja\'{g}{\i}nda belgilewdi\'{n} jaz{\i}l{\i}w{\i}, al o\'{n} ja\'{g}{\i}nda on{\i}\'{n}
        t\'{u}sindiriliwi beriledi.

        \begin{center}
        \begin{tabular}{rll}

        % after \\: \hline or \cline{col1-col2} \cline{col3-col4} ...
        $a=b$ & - & $a$ te\'{n} $b$. \\
        $a>b$ & - & $a$ \'{u}lken $b$ dan. \\
        $a\geq b$ & - & $a$ \'{u}lken yamasa te\'{n} $b$. \\
        $a<b$ & - & $a$ kishi $b$ dan. \\
        $a\leq b$ & - & $a$ kishi yamasa te\'{n} $b$. \\
        $\dfrac{a}{b},\,\, a|b,\,\, a:b$ & - & \'{a}piway{\i} b\'{o}lshek. \\
        $m=a\pm h$ & - & $m$ san{\i} $h$ qa deyingi d\'{a}llikte juw{\i}q \\
        & & t\'{u}rde $a$ san{\i}na te\'{n}.\\
        $a\cdot 10^n$ & - & sann{\i}\'{n} standart t\'{u}ri ($n$- on{\i}\'{n} t\'{a}rtibi, \\
        & & $1\leq a<10$). \\
        $|a|$ & - & $a$ san{\i}n{\i}\'{n} moduli. \\
        $\sqrt{}$ & - & arifmetikal{\i}q kvadrat koren belgisi. \\
        $\sqrt[n]{}$ & - & $n$ - d\'{a}rejeli arifmetikal{\i}q koren \\ &&belgisi. \\
        $N$ & - & barl{\i}q natural sanlar k\'{o}pligi. \\
        $Z$ & - & barl{\i}q p\'{u}tin sanlar k\'{o}pligi. \\
        $Z_0$ & - & barl{\i}q p\'{u}tin teris emes sanlar k\'{o}pligi. \\
        $Q$ & - & barl{\i}q racional sanlar k\'{o}pligi. \\
        $R$ & - & barl{\i}q haq{\i}yq{\i}y sanlar k\'{o}pligi, \\
        && sanlar tuwr{\i}s{\i}. \\
        $R_+$ & - & barl{\i}q o\'{n} haq{\i}yq{\i}y sanlar k\'{o}pligi. \\
        $R^2$ & - & sanlar tegisligi. \\
        $[a,\,b]$ &-& bas{\i} $a$ h\'{a}m aq{\i}r{\i} $b$ bol\'{g}an tuy{\i}q\\
        && aral{\i}q (kesindi), bunda $a<b$. \\
        \end{tabular}
        \end{center}

        \begin{center}

        \begin{tabular}{cll}
        $(a,\,b)$ &-& bas{\i} $a$ h\'{a}m aq{\i}r{\i} $b$ bol\'{g}an ash{\i}q \\
        && aral{\i}q (interval), bunda $a<b$.\\
        $(-\infty, +\infty)$ &-& sheksiz aral{\i}q, sanlar tuwri{\i}s{\i}. \\
        $\vec{a}$ & - & vektord{\i}\'{n} belgileniwi. \\
        $(a-\delta,\,a+\delta)$ & - & $a$ noqatt{\i}\'{n} $\delta$-d\'{o}geregi. \\
        $[x]$ & - & $x$ san{\i}n{\i}\'{n} p\'{u}tin b\'{o}legi. \\
        $\{x\}$ & - & $x$ san{\i}n{\i}\'{n} b\'{o}lshek b\'{o}legi. \\
        $|x|$ & - & $x$ san{\i}n{\i}\'{n} moduli (absolyut shamas{\i}). \\
        $f(x)$ & - & $f$ funkciyas{\i}n{\i}\'{n} $x$ noqatta\'{g}{\i} m\'{a}nisi. \\
        $D(f)$ & - & $f$ funkciyas{\i}n{\i}\'{n} an{\i}qlan{\i}w oblast{\i}. \\
        $E(f)$ & - & $f$ funkciyas{\i}n{\i}\'{n} m\'{a}nisler oblast{\i}. \\
        $\triangle x$ & - & $x$ argumentti\'{n} \'{o}simi. \\
        $\triangle f(x_0),\,\, \triangle f$ & - & $f$ funkciyas{\i}n{\i}\'{n} $x_0$ noqatta\'{g}{\i} \'{o}simi. \\

        $f'(x_0)$ & - & $f$ funkciyas{\i}n{\i}\'{n} $x_0$ noqatta\'{g}{\i} tuw{\i}nd{\i}s{\i} \\
        $e$ & - & $e$ san{\i}, $(e^x)^\prime = e^x$ bolatu\'{g}{\i}n k\'{o}rsetkishli \\ &&funkciyan{\i}\'{n} tiykar{\i}
        \\
        $\log_a$ & - & $a$ tiykar{\i} boy{\i}nsha logarifm \\
        $\lg$ & - & onl{\i}q logarifm (10 tiykarl{\i} logarifm) \\

        $\ln$ & - & natural logarifm ($e$ tiykarl{\i} logarifm). \\
        $\underset{\left[ a,b \right]}{\mathop{\max }}\,f$ & - & $f$ funkciyas{\i}n{\i}\'{n} $[a;b]$ kesindisindegi \\
        & & e\'{n} \'{u}lken m\'{a}nisi.\\
        $\underset{\left[ a,b \right]}{\mathop{\min }}\,f$ & - & $f$ funkciyas{\i}n{\i}\'{n} $[a;b]$ kesindisindegi \\
        && e\'{n} kishi m\'{a}nisi. \\
        $\int\limits_{a}^{b}{f( x )dx}$ & - & $f$ funkciyas{\i}n{\i}\'{n} $a$ dan $b$ \'{g}a deyingi \\
        && sheklerdegi integral{\i}. \\
        $\angle (a,\,b)$ & - & $a$ h\'{a}m $b$ t\'{a}repli m\'{u}yesh. \\
        $\angle AOB$ & - & $O$ t\'{o}bege h\'{a}m $A$ h\'{a}m $B$ noqatlar\'{g}a \\
        &&iye bol\'{g}an m\'{u}yesh.\\
        $\triangle ABC$ & - & t\'{o}beleri $A,B,C$ bol\'{g}an \'{u}shm\'{u}yeshlik. \\
        \end{tabular}
        \end{center}

        \begin{center}

        \begin{tabular}{cll}

        $a||b$ & - & $a$ tuwr{\i}s{\i} $b$ tuwr{\i}\'{g}a parallel. \\
        $a\perp b$ & - & $a$ tuwr{\i}s{\i} $b$ tuwr{\i}\'{g}a perpendikulyar. \\
        $^\circ$ & - & gradus. \\
        $^\prime$ & - & minut. \\
        $ABCD$ & - & t\'{o}rtm\'{u}yeshlikti\'{n} belgileniwi. \\
        $A(x,\,y),\,\,(x,\,y)$ & - & abscissas{\i} $x$ h\'{a}m ordinatas{\i} $y$ bol\'{g}an \\
        &&noqat. \\
        $F=F^\prime$ & - & figuralard{\i}\'{n} te\'{n}ligi. \\
        $F\sim F^\prime$ & - & $F$ figuras{\i} $F^\prime$ figura\'{g}a uqsas. \\
        $\vec{a},\,\, \overrightarrow{AB}$ & - & vektord{\i}\'{n} belgileniwi. \\
        $\vec{a}(a_1;a_2),\,\overline{(a_1;a_2)}$ & - & koordinatalar{\i} $a_1$ h\'{a}m $a_2$ bol\'{g}an vektor. \\
        $\vec{e_1},\,\vec{e_2}$ & - & koordinatal{\i}q vektorlar (ortlar). \\
        $\vec{a}\cdot \vec{b}$ & - & $\vec{a}$ h\'{a}m $\vec{b}$ vektorlard{\i}\'{n} skalyarl{\i}q \\ && k\'{o}beymesi.
        \\
        $\vec{a}^2$& - & $\vec{a}\cdot \vec{a}$ skalyarl{\i}q k\'{o}beymesi.\\
        $A_1 A_2 \ldots A_n$ & - & t\'{o}beleri $A_1 A_2 \ldots A_n$ bol\'{g}an s{\i}n{\i}q \\ && s{\i}z{\i}q. \\
        $S,\, S(F)$ & - & $F$ figuran{\i}\'{n} maydan{\i}. \\
        $\alpha,\,\beta,\,\gamma,\ldots$ & - & tegislikler ush{\i}n belgilewler. \\
        $xy,\,xz,\,yz$ & - & koordinatal{\i}q tegislikler. \\
        $(abc)$ & - & $(ab),(bc),(ac)$ tegis m\'{u}yeshlerden \\
        && d\'{u}zilgen \'{u}shjaql{\i} m\'{u}yesh. \\
        \end{tabular}

        \end{center}--}}
    </div>
    <script type="module" src="{{ asset('/frontend/assets/js/katex.js') }}"></script>
@endsection
