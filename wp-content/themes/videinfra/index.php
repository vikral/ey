
<style>

/* =========================================
MAIN PAGE
========================================= */

.briefs-search-page{

    max-width:1400px;
    margin:0 auto;

    padding:50px 24px;

    font-family:'Roboto',sans-serif;
}

/* =========================================
LAYOUT
========================================= */

.briefs-search-layout{

    display:grid;
    /* grid-template-columns:minmax(0,1fr) 340px; */

    gap:48px;

    align-items:start;
}

@media(max-width:1100px){

    .briefs-search-layout{

        grid-template-columns:1fr;
    }

}

/* =========================================
MAIN CONTENT
========================================= */

.briefs-search-main{
    min-width:0;
}

/* =========================================
SIDEBAR
========================================= */

.briefs-sidebar{

    display:none;
    flex-direction:column;

    gap:22px;

    position:sticky;
    top:110px;

    height:fit-content;

    font-family:'Roboto',sans-serif;
}

/* =========================================
SEARCH FORM
========================================= */

.briefs-search-form{

    margin-bottom:42px;
}

.briefs-search-form form{

    position:relative;

    max-width:760px;
}

.briefs-search-form input{

    width:100%;
    height:62px;

    border:1px solid #e5e5e5;
    border-radius:18px;

    padding:0 24px 0 58px;

    font-size:16px;

    outline:none;

    background:#fafafa;

    transition:.25s ease;
}

.briefs-search-form input:focus{

    border-color:#006AFE;

    background:#fff;

    box-shadow:0 0 0 4px rgba(0,106,254,.08);
}

.briefs-search-form svg{

    position:absolute;

    left:22px;
    top:50%;

    transform:translateY(-50%);

    width:20px;
    height:20px;

    color:#006AFE;
}

/* =========================================
TITLE
========================================= */

.briefs-search-title{

    font-size:34px;
    font-weight:800;

    color:#111;

    margin-bottom:36px;
}

.briefs-search-title span{

    color:#006AFE;
}

/* =========================================
RESULTS
========================================= */

.briefs-search-results{

    display:flex;
    flex-direction:column;

    gap:30px;
}

/* =========================================
CARD
========================================= */

.briefs-search-card{

    display:flex;
    gap:24px;

    padding-bottom:30px;

    border-bottom:1px solid #ededed;
}

/* =========================================
IMAGE
========================================= */

.briefs-search-image{

    width:290px;
    height:185px;

    flex-shrink:0;

    overflow:hidden;

    border-radius:14px;
}

.briefs-search-image img{

    width:100%;
    height:100%;

    object-fit:cover;

    transition:transform .35s ease;
}

.briefs-search-card:hover .briefs-search-image img{

    transform:scale(1.05);
}

/* =========================================
CONTENT
========================================= */

.briefs-search-content{

    flex:1;
}

/* =========================================
CATEGORY
========================================= */

.briefs-search-category{

    color:#006AFE;

    font-size:11px;
    font-weight:700;

    text-transform:uppercase;

    letter-spacing:.08em;

    margin-bottom:12px;
}

/* =========================================
POST TITLE
========================================= */

.briefs-search-post-title a{

    color:#111;

    text-decoration:none;

    font-size:28px;
    font-weight:800;

    line-height:1.25;

    transition:.2s ease;
}

.briefs-search-post-title a:hover{

    color:#006AFE;
}

/* =========================================
META
========================================= */

.briefs-search-meta{

    margin-top:14px;

    color:#777;

    font-size:13px;
}

/* =========================================
EXCERPT
========================================= */

.briefs-search-excerpt{

    margin-top:16px;

    color:#444;

    font-size:15px;

    line-height:1.8;
}

/* =========================================
NO RESULTS
========================================= */

.briefs-no-results{

    padding:60px 0;

    font-size:18px;

    color:#666;
}

/* =========================================
PAGINATION
========================================= */

.briefs-pagination{

    margin-top:50px;
}

.briefs-pagination .page-numbers{

    display:flex;
    align-items:center;

    gap:10px;

    list-style:none;

    padding:0;
    margin:0;
}

.briefs-pagination .page-numbers li{

    display:inline-flex;
}

.briefs-pagination a,
.briefs-pagination span{

    min-width:44px;
    height:44px;

    padding:0 16px;

    border-radius:12px;

    display:flex;
    align-items:center;
    justify-content:center;

    text-decoration:none;

    font-size:14px;
    font-weight:700;

    border:1px solid #e5e5e5;

    background:#fff;

    color:#111;

    transition:.2s ease;
}

.briefs-pagination a:hover{

    border-color:#006AFE;

    color:#006AFE;

    transform:translateY(-1px);
}

.briefs-pagination .current{

    background:#006AFE;
    border-color:#006AFE;

    color:#fff;
}

/* =========================================
SIDEBAR BOX
========================================= */

.briefs-sidebar-box{

    background:#fff;

    border:1px solid #e7e7e7;
    border-radius:16px;

    padding:20px;

    width:100%;

    transition:all .25s ease;

    box-shadow:
        0 4px 12px rgba(0,0,0,.03),
        0 10px 30px rgba(0,0,0,.04);
}

.briefs-sidebar-box:hover{

    transform:translateY(-2px);

    box-shadow:
        0 10px 24px rgba(0,0,0,.06),
        0 20px 50px rgba(0,0,0,.08);
}

/* =========================================
HEADINGS
========================================= */

.sidebar-heading{

    display:flex;
    align-items:center;

    gap:8px;

    padding-bottom:16px;
    margin-bottom:6px;

    border-bottom:1px solid #eeeeee;

    color:#111;

    font-size:16px;
    font-weight:700;
}

.sidebar-heading svg{

    width:15px;
    height:15px;

    color:#006AFE;

    flex-shrink:0;
}

/* =========================================
ROWS
========================================= */

.sidebar-row{

    display:flex;
    align-items:center;

    padding:10px 0;

    border-bottom:1px solid #f2f2f2;

    transition:all .2s ease;
}

.sidebar-row:last-child{

    border-bottom:none;
}

.sidebar-row:hover{

    transform:translateX(2px);
}

/* =========================================
LEFT
========================================= */

.sidebar-left{

    display:flex;
    align-items:center;

    gap:8px;
}

.sidebar-symbol{

    color:#006AFE;

    text-decoration:none;

    font-size:13px;
    font-weight:700;

    line-height:1;

    transition:.2s ease;
}

.sidebar-symbol:hover{

    color:#004ecc;
}

/* =========================================
PLUS BUTTON
========================================= */

.sidebar-add{

    width:22px;
    height:22px;

    border:1px solid #c9d7f3;
    border-radius:50%;

    display:flex;
    align-items:center;
    justify-content:center;

    color:#006AFE;

    background:#fff;

    font-size:15px;
    font-weight:700;

    line-height:1;

    cursor:pointer;

    transition:all .2s ease;
}

.sidebar-add:hover{

    background:#006AFE;

    color:#fff;

    border-color:#006AFE;
}

/* =========================================
RIGHT
========================================= */

.sidebar-right{

    margin-left:auto;

    display:flex;
    align-items:center;

    gap:8px;

    font-size:13px;
    line-height:1;
}

.sidebar-price{

    color:#444;

    font-weight:600;
}

.sidebar-change{

    font-weight:600;
}

.sidebar-change.up{

    color:#16a34a;
}

.sidebar-change.down{

    color:#dc2626;
}

/* =========================================
POWERED BY
========================================= */

.sidebar-powered{

    text-align:center;

    border-top:1px solid #f2f2f2;

    margin-top:8px;
    padding-top:14px;

    font-size:12px;

    color:#777;
}

.sidebar-powered a{

    color:#006AFE;

    text-decoration:none;

    font-weight:500;
}

/* =========================================
MOBILE
========================================= */

@media(max-width:767px){

    .briefs-search-page{

        padding:30px 16px;
    }

    .briefs-search-card{

        flex-direction:column;
    }

    .briefs-search-image{

        width:100%;
        height:220px;
    }

    .briefs-search-post-title a{

        font-size:22px;
    }

    .briefs-search-title{

        font-size:28px;
    }

    .briefs-search-layout{

        gap:30px;
    }

}

  /* =========================================
MOBILE PAGINATION
========================================= */

@media(max-width:767px){

    .briefs-pagination{

        overflow-x:auto;

        padding-bottom:6px;

        -ms-overflow-style:none;
        scrollbar-width:none;
    }

    .briefs-pagination::-webkit-scrollbar{
        display:none;
    }

    .briefs-pagination .page-numbers{

        flex-wrap:nowrap;

        width:max-content;

        gap:8px;
    }

    /* hide extra page numbers */

    .briefs-pagination .page-numbers li:not(:first-child):not(:last-child):not(.active){

        display:none;
    }

    .briefs-pagination .page-numbers .current{

        display:flex;
    }

    /* smaller buttons */

    .briefs-pagination a,
    .briefs-pagination span{

        min-width:38px;
        height:38px;

        padding:0 12px;

        font-size:13px;

        border-radius:10px;
    }

}

</style>

<div class="briefs-search-page">

    <div class="briefs-search-layout">

        <!-- MAIN CONTENT -->

        <div class="briefs-search-main">

            <!-- SEARCH -->

            <div class="briefs-search-form">

                <form role="search"
                      method="get"
                      action="<?php echo esc_url(home_url('/')); ?>">

                    <svg viewBox="0 0 20 20"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="2">

                        <circle cx="9" cy="9" r="6"></circle>

                        <line x1="13.5"
                              y1="13.5"
                              x2="18"
                              y2="18"></line>

                    </svg>

                    <input
                        type="search"
                        name="s"
                        value="<?php echo get_search_query(); ?>"
                        placeholder="Search articles, news, finance..."
                    >

                </form>

            </div>

            <!-- TITLE -->

            <div class="briefs-search-title">

                Search <span>Results</span>

            </div>

            <?php if(have_posts()): ?>

                <div class="briefs-search-results">

                    <?php while(have_posts()): the_post(); ?>

                        <?php

                        $category_name = '';

                        $categories = get_the_category();

                        if(!empty($categories)){

                            $category_name = $categories[0]->name;
                        }

                        ?>

                        <div class="briefs-search-card">

                            <?php if(has_post_thumbnail()): ?>

                                <a href="<?php the_permalink(); ?>"
                                   class="briefs-search-image">

                                    <?php the_post_thumbnail('large'); ?>

                                </a>

                            <?php endif; ?>

                            <div class="briefs-search-content">

                                <?php if($category_name): ?>

                                    <div class="briefs-search-category">

                                        <?php echo esc_html($category_name); ?>

                                    </div>

                                <?php endif; ?>

                                <div class="briefs-search-post-title">

                                    <a href="<?php the_permalink(); ?>">

                                        <?php the_title(); ?>

                                    </a>

                                </div>

                                <div class="briefs-search-meta">

                                    <?php echo human_time_diff(
                                        get_the_time('U'),
                                        current_time('timestamp')
                                    ); ?> ago

                                </div>

                                <div class="briefs-search-excerpt">

                                    <?php echo wp_trim_words(
                                        get_the_excerpt(),
                                        28
                                    ); ?>

                                </div>

                            </div>

                        </div>

                    <?php endwhile; ?>

                </div>

                <!-- PAGINATION -->

                <div class="briefs-pagination">

                    <?php

                    echo paginate_links([
                        'type'      => 'list',
                        'prev_text' => '←',
                        'next_text' => '→'
                    ]);

                    ?>

                </div>

            <?php else: ?>

                <div class="briefs-no-results">

                    No search results found.

                </div>

            <?php endif; ?>

        </div>

        <!-- SIDEBAR -->

        <aside class="briefs-sidebar">

            <!-- TRENDING STOCKS -->

            <div class="briefs-sidebar-box">

                <div class="sidebar-heading">

                    <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="2 14 7 8 11 12 18 4"></polyline>
                        <polyline points="14 4 18 4 18 8"></polyline>
                    </svg>

                    <span>Trending Stocks</span>

                </div>

                <div class="sidebar-row">

                    <div class="sidebar-left">

                        <a href="#" class="sidebar-symbol">NVDA</a>

                        <div class="sidebar-add">+</div>

                    </div>

                    <div class="sidebar-right">

                        <span class="sidebar-price">$142.18</span>

                        <span class="sidebar-change up">+2.34%</span>

                    </div>

                </div>

                <div class="sidebar-row">

                    <div class="sidebar-left">

                        <a href="#" class="sidebar-symbol">AAPL</a>

                        <div class="sidebar-add">+</div>

                    </div>

                    <div class="sidebar-right">

                        <span class="sidebar-price">$232.40</span>

                        <span class="sidebar-change up">+0.85%</span>

                    </div>

                </div>

                <div class="sidebar-row">

                    <div class="sidebar-left">

                        <a href="#" class="sidebar-symbol">TSLA</a>

                        <div class="sidebar-add">+</div>

                    </div>

                    <div class="sidebar-right">

                        <span class="sidebar-price">$351.22</span>

                        <span class="sidebar-change down">-1.42%</span>

                    </div>

                </div>

                <div class="sidebar-row">

                    <div class="sidebar-left">

                        <a href="#" class="sidebar-symbol">MSFT</a>

                        <div class="sidebar-add">+</div>

                    </div>

                    <div class="sidebar-right">

                        <span class="sidebar-price">$447.81</span>

                        <span class="sidebar-change up">+0.31%</span>

                    </div>

                </div>

                <div class="sidebar-row">

                    <div class="sidebar-left">

                        <a href="#" class="sidebar-symbol">GOOGL</a>

                        <div class="sidebar-add">+</div>

                    </div>

                    <div class="sidebar-right">

                        <span class="sidebar-price">$201.55</span>

                        <span class="sidebar-change up">+1.12%</span>

                    </div>

                </div>

                <div class="sidebar-powered">

                    Powered by <a href="#">Briefs Terminal</a>

                </div>

            </div>

            <!-- GLOBAL MARKETS -->

            <div class="briefs-sidebar-box">

                <div class="sidebar-heading">

                    <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="10" cy="10" r="8"></circle>
                        <line x1="2" y1="10" x2="18" y2="10"></line>
                        <path d="M10 2a15 15 0 0 1 0 16"></path>
                        <path d="M10 2a15 15 0 0 0 0 16"></path>
                    </svg>

                    <span>Global Markets</span>

                </div>

                <div class="sidebar-row">

                    <div class="sidebar-left">

                        <a href="#" class="sidebar-symbol">STOXX 600</a>

                        <div class="sidebar-add">+</div>

                    </div>

                    <div class="sidebar-right">

                        <span class="sidebar-price">528.43</span>

                        <span class="sidebar-change up">+0.56%</span>

                    </div>

                </div>

                <div class="sidebar-row">

                    <div class="sidebar-left">

                        <a href="#" class="sidebar-symbol">CSI 300</a>

                        <div class="sidebar-add">+</div>

                    </div>

                    <div class="sidebar-right">

                        <span class="sidebar-price">3,891.22</span>

                        <span class="sidebar-change down">-0.34%</span>

                    </div>

                </div>

                <div class="sidebar-row">

                    <div class="sidebar-left">

                        <a href="#" class="sidebar-symbol">NIKKEI 225</a>

                        <div class="sidebar-add">+</div>

                    </div>

                    <div class="sidebar-right">

                        <span class="sidebar-price">39,452.18</span>

                        <span class="sidebar-change up">+1.18%</span>

                    </div>

                </div>

                <div class="sidebar-row">

                    <div class="sidebar-left">

                        <a href="#" class="sidebar-symbol">FTSE 100</a>

                        <div class="sidebar-add">+</div>

                    </div>

                    <div class="sidebar-right">

                        <span class="sidebar-price">8,247.91</span>

                        <span class="sidebar-change up">+0.27%</span>

                    </div>

                </div>

                <div class="sidebar-powered">

                    Powered by <a href="#">Briefs Terminal</a>

                </div>

            </div>

        </aside>

    </div>

</div>
