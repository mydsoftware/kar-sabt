<?php
/**
 * When the news list shipped with the theme is newer than the one a site has stored.
 *
 * A site fetches the news feed every 6 to 8 days, spread at random so there is never a
 * release-day wave of requests. That also means a site updated to a new release can go a
 * week before its panel mentions the release - while the announcement was in its hands the
 * whole time, in the seed file the update just installed.
 *
 * So a site remembers which theme version its stored list was fetched under. While that
 * differs from the running version, the theme was updated since the last fetch, and the
 * seed it brought along may hold news the stored list cannot know about yet: those items
 * are shown in front of it, without any request. The next fetch records the new version,
 * and from then on the feed alone decides - which is what keeps a retired item from being
 * brought back by a seed that still carries it.
 *
 * For the same reason a seed should hold only the news that is new in its release.
 *
 * @since 8.2
 */
namespace enfold\news;

if( ! defined( 'ABSPATH' ) ) { exit; }		// Exit if accessed directly

if( ! class_exists( __NAMESPACE__ . '\aviaNewsSeedMerge', false ) )
{
	class aviaNewsSeedMerge
	{
		/**
		 * True when the stored list predates the running theme version.
		 *
		 * An unknown fetch version counts as older: lists stored before 8.2 never
		 * recorded one, and those are exactly the sites updating to it.
		 *
		 * @since 8.2
		 * @param string $fetched_version		theme version the stored list was fetched under
		 * @param string $running_version
		 * @return boolean
		 */
		static public function seed_is_newer( $fetched_version, $running_version )
		{
			$fetched_version = (string) $fetched_version;

			return '' === $fetched_version || $fetched_version !== (string) $running_version;
		}

		/**
		 * The stored list with the seed items it does not hold yet merged in.
		 *
		 * Items are told apart by id, so the copy the feed brings later replaces the seed's
		 * without a duplicate. Each merged item goes where its date puts it - in front of the
		 * first stored item that is older - and the stored items keep the order the feed
		 * gave them, because there the first item is a position the publisher chose, not a
		 * date. A seed item without a date has nothing to be placed by and goes to the front,
		 * after any undated seed items before it.
		 *
		 * @since 8.2
		 * @param array $stored			the list the site fetched
		 * @param array $seed			the list shipped with the theme
		 * @return array
		 */
		static public function merge( array $stored, array $seed )
		{
			$merged = $stored;
			$front = 0;

			foreach( self::missing_from( $stored, $seed ) as $item )
			{
				$date = self::date_of( $item );

				if( $date <= 0 )
				{
					array_splice( $merged, $front, 0, array( $item ) );
					$front ++;
					continue;
				}

				array_splice( $merged, self::position_for( $merged, $date ), 0, array( $item ) );
			}

			return $merged;
		}

		/**
		 * Seed items whose id the stored list does not hold, in seed order, each id once.
		 *
		 * @since 8.2
		 * @param array $stored
		 * @param array $seed
		 * @return array
		 */
		static protected function missing_from( array $stored, array $seed )
		{
			$known = array();

			foreach( $stored as $item )
			{
				if( isset( $item['id'] ) )
				{
					$known[ (string) $item['id'] ] = true;
				}
			}

			$missing = array();

			foreach( $seed as $item )
			{
				if( ! isset( $item['id'] ) || isset( $known[ (string) $item['id'] ] ) )
				{
					continue;
				}

				$known[ (string) $item['id'] ] = true;
				$missing[] = $item;
			}

			return $missing;
		}

		/**
		 * Index of the first dated item older than $date - the end of the list when none is.
		 *
		 * Undated items are passed over: they have no date to compare, and an equal date is
		 * not older, which keeps seed items of the same day in seed order.
		 *
		 * @since 8.2
		 * @param array $items
		 * @param int $date
		 * @return int
		 */
		static protected function position_for( array $items, $date )
		{
			foreach( array_values( $items ) as $index => $item )
			{
				$other = self::date_of( $item );

				if( $other > 0 && $other < $date )
				{
					return $index;
				}
			}

			return count( $items );
		}

		/**
		 * @since 8.2
		 * @param array $item
		 * @return int			unix time, 0 when the item has no date
		 */
		static protected function date_of( array $item )
		{
			return isset( $item['date'] ) ? (int) $item['date'] : 0;
		}
	}
}
