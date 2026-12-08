<?php if( have_rows('page-constructor') ):?>

	<?php while ( have_rows('page-constructor') ) : the_row(); ?>

		<?php if( get_row_layout() == 'text_block' ):?>

			<?php get_template_part('parts/page-constructor/text')?>

		<?php elseif( get_row_layout() == 'quest_block' ):?>

			<?php get_template_part('parts/page-constructor/quest-block')?>

		<?php elseif( get_row_layout() == 'leave_msg' ):?>

			<?php get_template_part('parts/page-constructor/leave-msg')?>

		<?php elseif( get_row_layout() == 'calc' ):?>

			<?php get_template_part('parts/page-constructor/calc')?>

		<?php elseif( get_row_layout() == 'rev_block' ):?>

			<?php get_template_part('parts/page-constructor/rev')?>

		<?php elseif( get_row_layout() == 'adv_block' ):?>

			<?php get_template_part('parts/page-constructor/adv')?>

		<?php elseif( get_row_layout() == 'int_block' ):?>

			<?php get_template_part('parts/page-constructor/int')?>

		<?php endif;?>

	<?php endwhile;?>

<?php else :?>

<?php endif;