def pascal_triangle(n):
    triangle = []
    for i in range(n):
        row = [1]
        if triangle:
            last_row = triangle[-1]
            row.extend([last_row[j] + last_row[j+1] for j in range(len(last_row)-1)])
            row.append(1)
        triangle.append(row)
    return triangle

if __name__ == "__main__":
    n = int(input("Ilosc wierzy: "))
    triangle = pascal_triangle(n)
    width = n * 2
    for row in triangle:
        row_str = ' '.join(map(str, row))
        print(row_str.center(width * 2))
