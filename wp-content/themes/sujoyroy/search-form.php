<form role="search" method="get" action="<?php echo home_url( '/' ); ?>" class="xs-search-group">
    <input type="search" class="form-control" id="search"
            placeholder="<?php echo esc_attr_x( 'Enter Search Keywords', 'placeholder' ) ?>"
            value="<?php echo get_search_query() ?>" name="s"
			title="<?php echo esc_attr_x( 'Search for:', 'label' ) ?>"
    />
    <button class="search-button" type="submit" value="<?php echo esc_attr_x( 'Search', 'submit button' ) ?>"><i class="icon flaticon-magnifying-glass-1"></i></button>
</form>
