<?php declare(strict_types=1);

namespace BrightNucleus\Collection\Tests\Unit;

use BrightNucleus\Collection\Column;
use BrightNucleus\Collection\Criteria;
use BrightNucleus\Collection\PostMetaQueryGenerator;
use BrightNucleus\Collection\PostTypeQueryGenerator;
use BrightNucleus\Collection\Table;
use PHPUnit\Framework\TestCase;

/**
 * @covers \BrightNucleus\Collection\PostMetaQueryGenerator
 * @covers \BrightNucleus\Collection\PostTypeQueryGenerator
 * @covers \BrightNucleus\Collection\WPQueryGenerator
 * @covers \BrightNucleus\Collection\WPMetaQuerySQLExpressionVisitor
 * @covers \BrightNucleus\Collection\WPQuerySQLExpressionVisitor
 * @covers \BrightNucleus\Collection\Column
 */
final class PostMetaQueryGeneratorTest extends TestCase
{
    public function test_empty_criteria_have_no_where_clause(): void
    {
        $generator = new PostMetaQueryGenerator(Criteria::create());
        self::assertSame('', $generator->getWhereClause());
    }

    public function test_column_objects_with_doctrine_expression_builder(): void
    {
        $column = new Column(Table::POSTMETA, 'post_id');
        $criteria = Criteria::create()->where(Criteria::expr()->in((string) $column, [1, 2, 3]));
        $generator = new PostMetaQueryGenerator($criteria);
        self::assertSame('WHERE postmeta.post_id IN (1,2,3)', $generator->getWhereClause());
    }

    /**
     * @dataProvider fieldNames
     */
    public function test_field_mapping(string $field, string $expected): void
    {
        $criteria = Criteria::create()->where(Criteria::expr()->eq($field, 'sample'));
        $generator = new PostMetaQueryGenerator($criteria);
        self::assertSame("WHERE {$expected} = 'sample'", $generator->getWhereClause());
    }

    public static function fieldNames(): array
    {
        return [
            'qualified field' => ['postmeta.post_id', 'postmeta.post_id'],
            'plain field' => ['meta_key', 'postmeta.meta_key'],
            'key' => ['key', 'postmeta.meta_key'],
            'id' => ['id', 'postmeta.meta_id'],
            'value' => ['value', 'postmeta.meta_value'],
            'other table' => [(string) new Column(Table::POSTS, 'ID'), 'posts.ID'],
        ];
    }

    public function test_post_query_joins_metadata_using_a_column_value(): void
    {
        $expression = Criteria::expr()->eq('postmeta.meta_key', 'color');
        $criteria = Criteria::create()->where($expression);
        $generator = new PostTypeQueryGenerator($criteria);
        $where = "WHERE (postmeta.meta_key = 'color' AND postmeta.post_id = posts.ID)";
        self::assertSame($where, $generator->getWhereClause());
        self::assertSame($expression, $criteria->getWhereExpression());
    }
}
