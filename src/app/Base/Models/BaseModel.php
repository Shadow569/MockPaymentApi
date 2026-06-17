<?php

namespace App\Base\Models;

use App\Base\Interfaces\ModelInterface;
use App\StorageAdapter\MysqlAdapter;

class BaseModel implements ModelInterface
{
    protected \PDO $connection;

    protected string $table;
    protected array $visibleColumns;
    protected array $fillableColumns;


    public function __construct()
    {
        $this->connection = (new MysqlAdapter())->getAdapter();
    }

    public function get(int|string $pkValue): array
    {
        $statement = $this->buildSelectByPkStatement($pkValue);
        $statement->execute();
        return $statement->fetch(\PDO::FETCH_ASSOC);
    }

    public function list(array $filters): array
    {
        $statement = $this->buildListStatement($filters);
        $statement->execute();
        return $statement->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function save(array $data): bool
    {
        $primaryKey = $this->getPrimaryKey();

        if(!empty($data[$primaryKey])){
            $pkValue = $data[$primaryKey];
            unset($data[$primaryKey]);
            $statement = $this->buildUpdateStatement($pkValue, $data);
        } else {
            $statement = $this->buildInsertStatement($data);
        }

        return $statement->execute();
    }

    public function delete(int|string $pkValue): bool
    {
        $statement = $this->buildDeleteStatement($pkValue);
        return $statement->execute();
    }

    protected function getPrimaryKey(): string
    {
        return 'id';
    }

    protected function buildSelectByPkStatement(int|string $pkValue): \PDOStatement
    {
        $visibleColumns = implode(',', $this->visibleColumns);
        $primaryKey = $this->getPrimaryKey();
        $sql = "SELECT $visibleColumns FROM $this->table WHERE $primaryKey = :pkValue";
        $statement = $this->connection->prepare($sql);
        $statement->bindValue(":pkValue", $pkValue);

        return $statement;
    }

    protected function buildListStatement(array $filters): \PDOStatement
    {
        $columns = implode(',', $this->visibleColumns);
        $sql = "SELECT $columns FROM $this->table";

        $conditionGroups = [];
        $bindings = [];

        $i = 0;

        foreach ($filters as $filterGroup){
            $conditions = [];

            foreach ($filterGroup as $filter){
                if(!in_array($filter['column'], $this->visibleColumns)){
                    throw new \Exception("{$filter['column']} is not valid");
                }

                $conditions[] = "{$filter['column']} {$filter['operator']} :{$filter['column']}_$i";
                $bindings[":{$filter['column']}_$i"] = $filter['value'];
                $i++;
            }

            if(!empty($conditions)){
                $conditionGroups[] = implode(' AND ', $conditions);
            }
        }

        $where = !empty($conditionGroups) ? ("WHERE " . implode(' OR ', $conditionGroups)) : '';
        $sql .= " $where";
        $statement = $this->connection->prepare($sql);

        foreach ($bindings as $placeholder => $value){
            $statement->bindValue($placeholder, $value);
        }

        return $statement;
    }

    protected function buildInsertStatement(array $data): \PDOStatement
    {
        $fillableColumns = implode(', ', $this->fillableColumns);
        $placeHolders = [];
        foreach ($this->fillableColumns as $column){
            $placeHolders[] = ":$column";
        }
        $placeHolderStr = implode(',', $placeHolders);
        $sql = "INSERT INTO $this->table($fillableColumns)
                VALUES($placeHolderStr)";
        $statement = $this->connection->prepare($sql);
        foreach ($this->fillableColumns as $column){
            $statement->bindValue(":$column", $data[$column]);
        }
        return $statement;
    }

    protected function buildUpdateStatement(int|string $pkValue, array $data): \PDOStatement
    {
        $primaryKey = $this->getPrimaryKey();
        $updateColumns = [];

        foreach ($this->fillableColumns as $column){
            $updateColumns[] = "$column = :$column";
        }

        $columns = implode(',', $updateColumns);

        $sql = "UPDATE $this->table 
                SET $columns
                WHERE $primaryKey = :pkValue";

        $statement = $this->connection->prepare($sql);
        foreach ($this->fillableColumns as $column){
            $statement->bindValue(":$column", $data[$column] ?? null);
        }

        $statement->bindValue(':pkValue', $pkValue);
        return $statement;
    }

    protected function buildDeleteStatement(int|string $pkValue): \PDOStatement
    {
        $primaryKey = $this->getPrimaryKey();
        $sql = "DELETE FROM $this->table WHERE $primaryKey = :pkValue";
        $statement = $this->connection->prepare($sql);
        $statement->bindValue(":pkValue", $pkValue);
        return $statement;
    }
}