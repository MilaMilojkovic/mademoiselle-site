<form action="<?php echo esc_url(home_url('/')); ?>" method="GET" class="search-form mb-5 mb-md-6 mb-lg-8">
    <div class="input-group">
        <input 
            value="<?php echo esc_attr(get_search_query()); ?>" 
            name="s" 
            type="text" 
            class="form-control" 
            placeholder="Search"
        >
        <button class="search-btn btn btn-outline-dark fas fa-magnifying-glass my-0 py-0" 
                type="submit" id="button-addon2">
        </button>
    </div>
</form><!--Search Form end-->